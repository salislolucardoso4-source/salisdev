<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\ChatLead;
use App\Models\ChatLog;
use App\Models\ContactMessage;
use App\Models\HeroSlider;
use App\Models\Portfolio;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class DummyContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sync tracked public/images/demo assets into storage/app/public/demo
        $srcDemo = public_path('images/demo');
        $dstDemo = storage_path('app/public/demo');
        if (File::isDirectory($srcDemo)) {
            File::ensureDirectoryExists($dstDemo);
            File::copyDirectory($srcDemo, $dstDemo);
        }

        // 2. Attach Cyber-Tech background visuals to the 4 Hero Sliders
        $sliderImages = [
            1 => 'demo/sliders/slide-1-brand.png',
            2 => 'demo/sliders/slide-2-mobile.png',
            3 => 'demo/sliders/slide-3-ai.png',
            4 => 'demo/sliders/slide-4-netsec.png',
        ];
        foreach ($sliderImages as $order => $imgPath) {
            HeroSlider::where('sort_order', $order)->update([
                'background_image' => $imgPath,
                'overlay_opacity' => 62,
            ]);
        }

        // 3. Attach thumbnails, architecture diagrams, and realistic views to Portfolios
        $portfolioMeta = [
            'prontu-servi-super-app' => [
                'thumbnail' => 'demo/portfolios/prontu-servi.png',
                'architecture_diagram' => 'demo/architectures/prontu-servi-arch.png',
                'views' => 148,
            ],
            'salisdev-ai-knowledge-assistant' => [
                'thumbnail' => 'demo/portfolios/salisdev-ai.png',
                'architecture_diagram' => 'demo/architectures/salisdev-ai-arch.png',
                'views' => 131,
            ],
            'zkteco-biometric-network-dashboard' => [
                'thumbnail' => 'demo/portfolios/zkteco-biometric.png',
                'architecture_diagram' => 'demo/architectures/zkteco-biometric-arch.png',
                'views' => 112,
            ],
            'enterprise-network-web-security-hardening' => [
                'thumbnail' => 'demo/portfolios/netsec-hardening.png',
                'architecture_diagram' => 'demo/architectures/netsec-hardening-arch.png',
                'views' => 96,
            ],
            'koperativa-mediru-digital-platforms' => [
                'thumbnail' => 'demo/portfolios/koperativa-mediru.png',
                'architecture_diagram' => 'demo/architectures/koperativa-mediru-arch.png',
                'views' => 124,
            ],
        ];
        foreach ($portfolioMeta as $slug => $meta) {
            Portfolio::where('slug', $slug)->update($meta);
        }

        // Add 6th featured portfolio for balanced 3x2 grid on frontpage
        Portfolio::updateOrCreate(
            ['slug' => 'lolucloud-devsecops-hosting-portal'],
            [
                'title' => 'Lolucloud DevSecOps & Server Monitoring Portal',
                'category' => 'web',
                'summary' => 'Centralized Linux/cPanel server telemetry, automated SSL/WAF health checks, and client billing portal for Timor-Leste cloud hosting.',
                'challenge' => 'Hosting teams lacked unified visibility into server uptime, SSL expiration dates, and brute-force alerts across multiple Linux & cPanel nodes.',
                'solution' => 'Built a Laravel 12 + Live Telemetry dashboard with automated webhook alerts, zero-downtime deployment hooks, and encrypted backup verification.',
                'tech_stack' => ['Laravel 12', 'Docker', 'Linux', 'Cloudflare', 'MySQL 8', 'Alpine.js'],
                'impact_metrics' => [
                    ['label' => 'Node Uptime', 'value' => '99.98%'],
                    ['label' => 'Alert Latency', 'value' => '< 5 sec'],
                    ['label' => 'SSL Auto-Renew', 'value' => '100%'],
                ],
                'thumbnail' => 'demo/portfolios/netsec-hardening.png',
                'architecture_diagram' => 'demo/architectures/netsec-hardening-arch.png',
                'live_url' => 'https://salisdev.com',
                'github_url' => 'https://github.com/salislolucardoso4-source',
                'is_featured' => true,
                'sort_order' => 6,
                'views' => 87,
            ]
        );

        // 4. Attach cover images & views to existing 4 Blog Posts + add 5th article (Enterprise Web Systems)
        $blogMeta = [
            'architecting-low-bandwidth-super-apps-flutter' => ['cover_image' => 'demo/blog/flutter-super-app.png', 'views' => 94],
            'building-grounded-multilingual-gemini-rag-laravel-12' => ['cover_image' => 'demo/blog/gemini-rag.png', 'views' => 128],
            'integrating-zkteco-biometric-mikrotik-vlans-laravel' => ['cover_image' => 'demo/blog/zkteco-vlan.png', 'views' => 76],
            'owasp-top-10-cpanel-linux-hardening-laravel' => ['cover_image' => 'demo/blog/owasp-hardening.png', 'views' => 115],
        ];
        foreach ($blogMeta as $slug => $meta) {
            BlogPost::where('slug', $slug)->update($meta);
        }

        $webCat = BlogCategory::where('service_key', 'web')->first();
        if ($webCat) {
            BlogPost::updateOrCreate(
                ['slug' => 'designing-audit-safe-cooperative-finance-laravel-12'],
                [
                    'blog_category_id' => $webCat->id,
                    'title' => 'Designing Audit-Safe Cooperative Finance & Marketplace Systems in Laravel 12',
                    'meta_title' => 'Audit-Safe Cooperative Finance Systems in Laravel 12 | SalisDev',
                    'meta_description' => 'How Koperativa and MEDIRU achieve zero reconciliation drift using double-entry ledgers and role-based access control in Laravel 12.',
                    'excerpt' => 'Architectural patterns behind koperativa.salisdev.com and merkadu.salisdev.com: immutable double-entry ledgers, RBAC, and cPanel performance.',
                    'content' => "Financial cooperatives and multi-vendor marketplaces require strict data integrity—every credit, debit, and settlement must be auditable.\n\n### 1. Immutable Double-Entry Ledger\nInstead of overwriting a single `balance` column, record every movement as paired ledger entries inside a database transaction (`DB::transaction`) with row-level locking (`lockForUpdate`).\n\n### 2. Role-Based Approval Workflows\nSeparate teller input, treasurer verification, and executive audit views so financial reports remain tamper-evident.\n\n### 3. Shared/Cloud cPanel Optimization\nCombine `config:cache`, `route:cache`, `view:cache`, and indexed MySQL 8 reporting queries to deliver sub-100ms dashboard loads even on standard cPanel hosting.",
                    'cover_image' => 'demo/blog/enterprise-laravel.png',
                    'tags' => ['Laravel 12', 'MySQL 8', 'Koperativa', 'Enterprise Web'],
                    'read_time_minutes' => 6,
                    'is_published' => true,
                    'published_at' => now()->subHours(18),
                    'views' => 68,
                ]
            );
        }

        // 5. Add a 4th Verified Testimonial
        Testimonial::updateOrCreate(
            ['organization' => 'Genny Legal Office', 'client_name' => 'Senior Legal Partner'],
            [
                'role' => 'Managing Partner',
                'project_tag' => 'AI & Cloud Security',
                'rating' => 5,
                'quote' => 'Salisdev secured our document workflow, hardened our cloud email & web portals, and delivered a custom AI knowledge assistant that saves hours of legal research every week.',
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        // 6. Populate 7-day Dummy Chat Logs, Leads & Contact Messages (only if empty)
        if (ChatLog::count() === 0) {
            $sampleChats = [
                ['days' => 6, 'topic' => 'mobile_apps', 'q' => 'Can Salisdev build an Android and iOS delivery app like Prontu Servi?', 'a' => 'Yes! Salistiao builds Flutter, Kotlin & Swift mobile apps with real-time GPS dispatch and Laravel APIs.'],
                ['days' => 5, 'topic' => 'network_security', 'q' => 'Do you configure MikroTik VLANs and ZKTeco biometric attendance?', 'a' => 'Yes, Salisdev integrates ZKTeco terminals over segmented 192.168.x.x VLANs with real-time web HR dashboards.'],
                ['days' => 4, 'topic' => 'ai_solutions', 'q' => 'How does your Gemini RAG chatbot work with our company database?', 'a' => 'We ground Google Gemini directly in your verified MySQL knowledge base with CSRF protection and rate limiting.'],
                ['days' => 3, 'topic' => 'pricing_quote', 'q' => 'I want to request a project quote for a cooperative web platform.', 'a' => 'Please share your Name, Email/WhatsApp, and Project Scope in the consultation form below or WhatsApp +670 7874 3386.'],
                ['days' => 2, 'topic' => 'network_security', 'q' => 'We need an OWASP security audit for our cPanel Laravel portal.', 'a' => 'Salisdev provides full OWASP Top 10 auditing, Linux/cPanel hardening, WAF/SSL setup, and remediation reports.'],
                ['days' => 1, 'topic' => 'mobile_apps', 'q' => 'What tech stack powers Prontu Servi?', 'a' => 'Prontu Servi uses Flutter, Kotlin, Swift, Laravel REST API, WebSockets, and Google Maps.'],
                ['days' => 0, 'topic' => 'pricing_quote', 'q' => 'Can we schedule a technical retainer for our Dili office network?', 'a' => 'Yes! Our Dedicated Technical Retainer covers priority WhatsApp SLA, MikroTik/Cisco monitoring, and monthly server patching.'],
            ];

            foreach ($sampleChats as $idx => $c) {
                $ts = now()->subDays($c['days'])->subHours($idx);
                $log = new ChatLog([
                    'session_id' => 'demo-sess-' . ($idx + 1),
                    'visitor_message' => $c['q'],
                    'ai_reply' => $c['a'],
                    'detected_topic' => $c['topic'],
                    'mode' => 'live',
                    'ip_address' => '127.0.0.1',
                ]);
                $log->created_at = $ts;
                $log->updated_at = $ts;
                $log->save();
            }
        }

        if (ChatLead::count() === 0) {
            $leads = [
                ['visitor_name' => 'Antonio Ximenes', 'contact_info' => '+670 7721 4410', 'project_interest' => 'Android & iOS courier tracking app for Dili & Baucau', 'status' => 'new', 'days' => 1],
                ['visitor_name' => 'Helena Soares', 'contact_info' => 'helena@timorcoop.tl', 'project_interest' => 'Cooperative finance portal & Gemini AI member support assistant', 'status' => 'in_discussion', 'days' => 3],
                ['visitor_name' => 'Mateus Guterres', 'contact_info' => '+670 7811 9032', 'project_interest' => 'MikroTik dual-WAN failover + ZKTeco biometric HR dashboard', 'status' => 'proposal_sent', 'days' => 5],
            ];
            foreach ($leads as $l) {
                $ts = now()->subDays($l['days']);
                $lead = new ChatLead([
                    'visitor_name' => $l['visitor_name'],
                    'contact_info' => $l['contact_info'],
                    'project_interest' => $l['project_interest'],
                    'conversation_summary' => 'Captured via Salisdev AI Assistant consultation flow.',
                    'status' => $l['status'],
                ]);
                $lead->created_at = $ts;
                $lead->updated_at = $ts;
                $lead->save();
            }
        }

        if (ContactMessage::count() === 0) {
            $msgs = [
                ['name' => 'Pedro Amaral', 'email' => 'pedro@dili-enterprise.tl', 'subject' => 'Proposal Request: Enterprise Network & Security Audit', 'message' => 'Hello Salistiao, we would like to schedule an OWASP audit and MikroTik VLAN redesign for our 40-user office in Dili.', 'is_read' => false, 'days' => 1],
                ['name' => 'Clara Fernandes', 'email' => 'clara@merkadudigital.tl', 'subject' => 'Mobile App Consultation', 'message' => 'Interested in building a Flutter customer ordering app integrated with our existing Laravel backend.', 'is_read' => true, 'days' => 4],
            ];
            foreach ($msgs as $m) {
                $ts = now()->subDays($m['days']);
                $msg = new ContactMessage([
                    'name' => $m['name'],
                    'email' => $m['email'],
                    'subject' => $m['subject'],
                    'message' => $m['message'],
                    'is_read' => $m['is_read'],
                ]);
                $msg->created_at = $ts;
                $msg->updated_at = $ts;
                $msg->save();
            }
        }

        // Flush all frontend caches so frontpage shows dummy data immediately
        Cache::forget('active_hero_sliders');
        Cache::forget('salisdev.homepage_data');
        Cache::forget('salisdev.site_settings');
    }
}
