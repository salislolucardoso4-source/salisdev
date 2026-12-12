<?php

namespace App\Services;

use App\Models\AiKnowledgeBase;
use App\Models\BlogPost;
use App\Models\ChatLog;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiChatService
{
    public function handleMessage(string $userMessage, array $history = [], ?string $sessionId = null, ?string $ipAddress = null): array
    {
        $userMessage = trim($userMessage);
        $showLeadForm = $this->detectLeadIntent($userMessage);
        $topic = $this->detectTopic($userMessage);

        $apiKey = (string) config('services.gemini.api_key', '');
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');

        if ($apiKey === '' || str_contains($apiKey, 'your_gemini_api_key')) {
            $reply = $this->localGroundedFallback($userMessage, $showLeadForm);
            $this->recordLog($sessionId, $userMessage, $reply, $topic, 'simulation', $ipAddress);

            return [
                'reply' => $reply,
                'mode' => 'simulation',
                'show_lead_form' => $showLeadForm,
            ];
        }

        $systemInstruction = $this->buildSystemInstruction();
        $contents = [];

        foreach (array_slice($history, -8) as $turn) {
            if (($turn['text'] ?? '') === $userMessage && ($turn['role'] ?? '') === 'user') {
                continue;
            }
            $contents[] = [
                'role' => $turn['role'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $turn['text']]],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            $model
        );

        try {
            $response = Http::timeout(25)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])
                ->post($endpoint, [
                    'system_instruction' => [
                        'parts' => [['text' => $systemInstruction]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.45,
                        'maxOutputTokens' => 750,
                    ],
                ]);

            if ($response->status() === 429) {
                $reply = 'The Salisdev AI service is currently experiencing high demand (quota limit reached). You can still reach Salistiao directly on WhatsApp at **+670 7874 3386** or submit the inquiry form on `salisdev.com`.';
                $this->recordLog($sessionId, $userMessage, $reply, $topic, 'fallback', $ipAddress);

                return ['reply' => $reply, 'mode' => 'fallback', 'show_lead_form' => $showLeadForm];
            }

            if ($response->failed()) {
                Log::warning('Gemini API error', ['status' => $response->status(), 'body' => $response->body()]);
                $reply = $this->localGroundedFallback($userMessage, $showLeadForm);
                $this->recordLog($sessionId, $userMessage, $reply, $topic, 'simulation', $ipAddress);

                return ['reply' => $reply, 'mode' => 'simulation', 'show_lead_form' => $showLeadForm];
            }

            $replyText = data_get($response->json(), 'candidates.0.content.parts.0.text');
            if (! is_string($replyText) || trim($replyText) === '') {
                $reply = $this->localGroundedFallback($userMessage, $showLeadForm);
                $this->recordLog($sessionId, $userMessage, $reply, $topic, 'simulation', $ipAddress);

                return ['reply' => $reply, 'mode' => 'simulation', 'show_lead_form' => $showLeadForm];
            }

            if (str_contains($replyText, '[SHOW_LEAD_FORM]')) {
                $showLeadForm = true;
                $replyText = trim(str_replace('[SHOW_LEAD_FORM]', '', $replyText));
            }

            $this->recordLog($sessionId, $userMessage, $replyText, $topic, 'live', $ipAddress);

            return [
                'reply' => $replyText,
                'mode' => 'live',
                'show_lead_form' => $showLeadForm,
            ];
        } catch (Throwable $e) {
            Log::error('Gemini API request exception', ['error' => $e->getMessage()]);
            $reply = $this->localGroundedFallback($userMessage, $showLeadForm);
            $this->recordLog($sessionId, $userMessage, $reply, $topic, 'simulation', $ipAddress);

            return ['reply' => $reply, 'mode' => 'simulation', 'show_lead_form' => $showLeadForm];
        }
    }

    public function buildSystemInstruction(): string
    {
        $knowledgeContext = AiKnowledgeBase::where('is_active', true)->get()
            ->map(fn (AiKnowledgeBase $kb) => "### {$kb->topic}\n{$kb->content}")
            ->implode("\n\n");

        $syncPortfolios = SiteSetting::getValue('ai_auto_sync_portfolios', '1') === '1';
        $syncBlogs = SiteSetting::getValue('ai_auto_sync_blogs', '1') === '1';

        $portfolioContext = '';
        if ($syncPortfolios) {
            $portfolioContext = Portfolio::orderBy('sort_order')->get()->map(function (Portfolio $p) {
                $stack = is_array($p->tech_stack) ? implode(', ', $p->tech_stack) : '';
                return "- {$p->title} ({$p->category}): {$p->summary} | Challenge: {$p->challenge} | Solution: {$p->solution} | Stack: {$stack}" . ($p->live_url ? " | URL: {$p->live_url}" : '');
            })->implode("\n");
        }

        $blogContext = '';
        if ($syncBlogs) {
            $blogContext = BlogPost::with('category')->where('is_published', true)->latest('published_at')->take(10)->get()
                ->map(fn (BlogPost $b) => "- [{$b->category?->name}] {$b->title} (/blog/{$b->slug}): {$b->excerpt}")
                ->implode("\n");
        }

        return <<<PROMPT
You are the official **Salisdev AI Assistant** for **Salistiao Alfaya Cardoso** (`salisdev.com`), an Android & iOS Developer, Artificial Intelligence Engineer, and Network & Security Specialist based in Dili, Timor-Leste.

STRICT GROUNDING RULES:
1. Answer ONLY using the verified knowledge base, portfolio projects, and published engineering articles below. Do not invent fake clients or unverified prices.
2. Reply concisely in clean Markdown (bolding and bullet points) and match the visitor's language (English, Tetum, Portuguese, or Bahasa Indonesia).
3. Official contact details: Website `https://salisdev.com`, Direct WhatsApp `+670 7874 3386`, GitHub `salislolucardoso4-source`.
4. LEAD CAPTURE: Whenever the user expresses interest in hiring Salistiao, consulting, pricing, or requesting a quote/proposal, politely ask for their **Name**, **Email or WhatsApp**, and **Project Scope**, and append `[SHOW_LEAD_FORM]` at the end of your reply.

VERIFIED KNOWLEDGE BASE:
{$knowledgeContext}

VERIFIED PORTFOLIO PROJECTS:
{$portfolioContext}

PUBLISHED TECHNICAL BLOG ARTICLES:
{$blogContext}
PROMPT;
    }

    protected function detectLeadIntent(string $message): bool
    {
        $lower = mb_strtolower($message);
        foreach (['quote', 'hire', 'pricing', 'price', 'cost', 'budget', 'consult', 'proposal', 'retainer', 'audit', 'orsamentu', 'orçamento', 'contratar', 'penawaran', 'harga', 'biaya', 'kerjasama'] as $kw) {
            if (str_contains($lower, $kw)) {
                return true;
            }
        }
        return false;
    }

    protected function detectTopic(string $message): string
    {
        $lower = mb_strtolower($message);
        if (str_contains($lower, 'quote') || str_contains($lower, 'price') || str_contains($lower, 'hire') || str_contains($lower, 'proposal') || str_contains($lower, 'penawaran')) {
            return 'pricing_quote';
        }
        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'ios') || str_contains($lower, 'flutter') || str_contains($lower, 'prontu')) {
            return 'mobile_apps';
        }
        if (str_contains($lower, 'network') || str_contains($lower, 'mikrotik') || str_contains($lower, 'cisco') || str_contains($lower, 'zkteco') || str_contains($lower, 'security') || str_contains($lower, 'owasp')) {
            return 'network_security';
        }
        if (str_contains($lower, 'ai') || str_contains($lower, 'gemini') || str_contains($lower, 'chatbot') || str_contains($lower, 'rag')) {
            return 'ai_solutions';
        }
        return 'general';
    }

    protected function recordLog(?string $sessionId, string $message, string $reply, string $topic, string $mode, ?string $ip): void
    {
        try {
            ChatLog::create([
                'session_id' => $sessionId,
                'visitor_message' => $message,
                'ai_reply' => $reply,
                'detected_topic' => $topic,
                'mode' => $mode,
                'ip_address' => $ip,
            ]);
        } catch (Throwable) {
            // Do not block chat if logging table is unavailable
        }
    }

    protected function localGroundedFallback(string $message, bool $showLeadForm): string
    {
        $lower = mb_strtolower($message);

        if ($showLeadForm) {
            return 'I can connect you directly with **Salistiao Alfaya Cardoso** for a tailored proposal! Please complete the **Project Consultation Request** form below (Name, Email/WhatsApp, and Project Scope), or message on WhatsApp at **+670 7874 3386**.';
        }

        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'ios') || str_contains($lower, 'prontu')) {
            return "**Mobile App Engineering (Android & iOS):**\n- **Prontu Servi (Super App):** Multi-service ride-hailing, delivery & on-demand platform built with Flutter, Kotlin, Swift, and Laravel API.\n- Resilient native & cross-platform apps with real-time GPS and secure REST APIs.";
        }

        if (str_contains($lower, 'network') || str_contains($lower, 'security') || str_contains($lower, 'mikrotik') || str_contains($lower, 'cisco') || str_contains($lower, 'zkteco')) {
            return "**Network & Cybersecurity Services:**\n- **MikroTik & Cisco Architecture:** VLAN segmentation, routing/switching, and dual-WAN failover.\n- **ZKTeco Biometric Integration:** Direct IP (`192.168.x.x`) attendance dashboards.\n- **Security Hardening:** OWASP penetration testing, Linux/cPanel/aaPanel hardening, Docker, and SSL/WAF.";
        }

        return "Welcome to **Salisdev** (`salisdev.com`)! Salistiao Alfaya Cardoso in Dili, Timor-Leste specializes in **Android & iOS Apps**, **Gemini AI & RAG Automation**, **MikroTik/Cisco Network Engineering**, and **Enterprise Laravel Systems** (`koperativa.salisdev.com`, `merkadu.salisdev.com`).\n\nAsk about any project, read technical guides on `/blog`, or reach out on WhatsApp at **+670 7874 3386**.";
    }
}
