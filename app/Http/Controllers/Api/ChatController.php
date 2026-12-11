<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiKnowledgeBase;
use App\Models\Portfolio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:2000'],
        ]);

        $userMessage = trim($validated['message']);
        $history = $validated['history'] ?? [];
        $showLeadForm = $this->detectLeadIntent($userMessage);

        $apiKey = (string) config('services.gemini.api_key', '');
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');

        // Graceful fallback when GEMINI_API_KEY is not configured yet
        if ($apiKey === '' || str_contains($apiKey, 'your_gemini_api_key')) {
            return response()->json([
                'reply' => $this->localGroundedFallback($userMessage, $showLeadForm),
                'mode' => 'simulation',
                'show_lead_form' => $showLeadForm,
            ]);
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
                        'maxOutputTokens' => 700,
                    ],
                ]);

            if ($response->status() === 429) {
                return response()->json([
                    'reply' => 'The Salisdev AI service is currently experiencing high demand (quota limit reached). You can still reach Salistiao directly on WhatsApp at **+670 7874 3386** or submit the inquiry form on `salisdev.com`.',
                    'mode' => 'fallback',
                    'show_lead_form' => $showLeadForm,
                ]);
            }

            if ($response->failed()) {
                Log::warning('Gemini API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'reply' => $this->localGroundedFallback($userMessage, $showLeadForm),
                    'mode' => 'simulation',
                    'show_lead_form' => $showLeadForm,
                ]);
            }

            $replyText = data_get($response->json(), 'candidates.0.content.parts.0.text');

            if (! is_string($replyText) || trim($replyText) === '') {
                return response()->json([
                    'reply' => $this->localGroundedFallback($userMessage, $showLeadForm),
                    'mode' => 'simulation',
                    'show_lead_form' => $showLeadForm,
                ]);
            }

            if (str_contains($replyText, '[SHOW_LEAD_FORM]')) {
                $showLeadForm = true;
                $replyText = trim(str_replace('[SHOW_LEAD_FORM]', '', $replyText));
            }

            return response()->json([
                'reply' => $replyText,
                'mode' => 'live',
                'show_lead_form' => $showLeadForm,
            ]);
        } catch (Throwable $e) {
            Log::error('Gemini API request exception', ['error' => $e->getMessage()]);

            return response()->json([
                'reply' => $this->localGroundedFallback($userMessage, $showLeadForm),
                'mode' => 'simulation',
                'show_lead_form' => $showLeadForm,
            ]);
        }
    }

    protected function buildSystemInstruction(): string
    {
        $portfolios = Portfolio::orderBy('sort_order')->get();
        $knowledgeItems = AiKnowledgeBase::where('is_active', true)->get();

        $portfolioContext = $portfolios->map(function (Portfolio $p) {
            $stack = is_array($p->tech_stack) ? implode(', ', $p->tech_stack) : '';
            return "- {$p->title} ({$p->category}): {$p->summary} | Challenge: {$p->challenge} | Solution: {$p->solution} | Stack: {$stack}" . ($p->live_url ? " | URL: {$p->live_url}" : '');
        })->implode("\n");

        $knowledgeContext = $knowledgeItems->map(function (AiKnowledgeBase $kb) {
            return "### {$kb->topic}\n{$kb->content}";
        })->implode("\n\n");

        return <<<PROMPT
You are the official **Salisdev AI Assistant** for **Salistiao Alfaya Cardoso** (`salisdev.com`), an Android & iOS Developer, Artificial Intelligence Engineer, and Network & Security Specialist based in Dili, Timor-Leste.

STRICT GROUNDING RULES:
1. Answer ONLY using the verified knowledge base and portfolio projects below. Do not invent fake clients, certifications, or unverified prices.
2. Reply concisely in clean Markdown (bolding and bullet points) and match the visitor's language (English, Tetum, Portuguese, or Bahasa Indonesia).
3. Official contact details: Website `https://salisdev.com`, Direct WhatsApp `+670 7874 3386`, GitHub `salislolucardoso4-source`.
4. LEAD CAPTURE: Whenever the user expresses interest in hiring Salistiao, consulting, pricing, or requesting a quote, politely ask for their **Name**, **Email or WhatsApp**, and **Project Scope**, and append the exact token `[SHOW_LEAD_FORM]` at the end of your reply so the UI displays the lead capture form.

VERIFIED KNOWLEDGE BASE:
{$knowledgeContext}

VERIFIED PORTFOLIO PROJECTS:
{$portfolioContext}
PROMPT;
    }

    protected function detectLeadIntent(string $message): bool
    {
        $lower = mb_strtolower($message);
        $keywords = [
            'quote', 'hire', 'pricing', 'price', 'cost', 'budget', 'consult',
            'proposal', 'project inquiry', 'orsamentu', 'orçamento', 'contratar',
            'penawaran', 'harga', 'biaya', 'kerjasama',
        ];

        foreach ($keywords as $keyword) {
            if (str_contains($lower, $keyword)) {
                return true;
            }
        }

        return false;
    }

    protected function localGroundedFallback(string $message, bool $showLeadForm): string
    {
        $lower = mb_strtolower($message);

        if ($showLeadForm) {
            return 'I can connect you directly with **Salistiao Alfaya Cardoso** for a tailored proposal! Please complete the **Project Consultation Request** form below (Name, Email/WhatsApp, and Project Scope), or message on WhatsApp at **+670 7874 3386**.';
        }

        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'ios') || str_contains($lower, 'prontu')) {
            return "**Mobile App Engineering (Android & iOS):**\n- **Prontu Servi (Super App):** Multi-service ride-hailing, delivery & on-demand platform built with Flutter, Kotlin, Swift, and Laravel API.\n- Salistiao builds resilient native & cross-platform apps with real-time GPS, push notifications, and secure REST APIs.";
        }

        if (str_contains($lower, 'network') || str_contains($lower, 'security') || str_contains($lower, 'mikrotik') || str_contains($lower, 'cisco') || str_contains($lower, 'zkteco')) {
            return "**Network & Cybersecurity Services:**\n- **MikroTik & Cisco Architecture:** VLAN segmentation, routing/switching, and dual-WAN failover.\n- **ZKTeco Biometric Integration:** Direct IP (`192.168.x.x`) attendance dashboards.\n- **Security Hardening:** OWASP penetration testing, Linux/cPanel/aaPanel hardening, Docker, and SSL/WAF.";
        }

        return "Welcome to **Salisdev** (`salisdev.com`)! Salistiao Alfaya Cardoso in Dili, Timor-Leste specializes in **Android & iOS Apps**, **Gemini AI & RAG Automation**, **MikroTik/Cisco Network Engineering**, and **Enterprise Laravel Systems** (`koperativa.salisdev.com`, `merkadu.salisdev.com`).\n\nAsk about a specific project or request a quote anytime, or reach out on WhatsApp at **+670 7874 3386**.";
    }
}
