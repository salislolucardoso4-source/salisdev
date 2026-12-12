<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Android & iOS Development',
                'slug' => 'android-ios-development',
                'service_key' => 'mobile',
                'icon' => 'fa-solid fa-mobile-screen-button',
                'description' => 'Flutter, Kotlin, Swift, offline-first mobile architecture, and real-time GPS dispatch engineering.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Artificial Intelligence',
                'slug' => 'artificial-intelligence',
                'service_key' => 'ai',
                'icon' => 'fa-solid fa-brain',
                'description' => 'Google Gemini API integrations, RAG chatbots, prompt grounding, and automated enterprise workflows.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Network Engineering',
                'slug' => 'network-engineering',
                'service_key' => 'network',
                'icon' => 'fa-solid fa-network-wired',
                'description' => 'Enterprise MikroTik & Cisco routing, VLAN segmentation, dual-WAN failover, and ZKTeco biometric IoT integration.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Cybersecurity & Cloud',
                'slug' => 'cybersecurity-cloud',
                'service_key' => 'cybersecurity',
                'icon' => 'fa-solid fa-shield-halved',
                'description' => 'OWASP Top 10 web penetration testing, Linux/cPanel/aaPanel hardening, Docker, and SSL/WAF defense.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Enterprise Web Systems',
                'slug' => 'enterprise-web-systems',
                'service_key' => 'web',
                'icon' => 'fa-solid fa-server',
                'description' => 'High-performance Laravel 12, MySQL 8, REST APIs, and digital platforms for cooperatives and businesses.',
                'sort_order' => 5,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $model = BlogCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['service_key']] = $model->id;
        }

        $posts = [
            [
                'blog_category_id' => $categoryMap['mobile'],
                'title' => 'Architecting Low-Bandwidth Ride-Hailing & Delivery Super Apps in Flutter',
                'slug' => 'architecting-low-bandwidth-super-apps-flutter',
                'excerpt' => 'How we engineered Prontu Servi for Dili using Flutter, native background GPS services, WebSockets, and resilient offline recovery.',
                'content' => "Building a multi-service super app like **Prontu Servi** in regions with fluctuating mobile connectivity requires designing for resilience from day one.\n\n### 1. Lightweight Real-Time Telemetry\nInstead of polling heavy JSON payloads every second, we stream compact GPS coordinates over persistent WebSockets with exponential backoff and local SQLite buffering whenever cellular signal drops.\n\n### 2. Native Background Services\nDriver location tracking must survive OS battery optimization. Combining Flutter with lightweight Kotlin (Android Foreground Service) and Swift (CoreLocation) bridges guarantees reliable dispatch accuracy without draining battery.\n\n### 3. Laravel API & Queue-Driven Dispatch\nOn the backend, incoming ride and delivery orders are matched asynchronously, ensuring fast API responses and clean audit logs for every trip and wallet transaction.",
                'tags' => ['Flutter', 'Kotlin', 'Swift', 'Prontu Servi', 'WebSockets'],
                'read_time_minutes' => 6,
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'blog_category_id' => $categoryMap['ai'],
                'title' => 'Building a Grounded Multilingual Gemini RAG Assistant in Laravel 12',
                'slug' => 'building-grounded-multilingual-gemini-rag-laravel-12',
                'excerpt' => 'Eliminate AI hallucinations by dynamically injecting verified MySQL portfolios and knowledge base records into Google Gemini system instructions.',
                'content' => "Enterprise AI chatbots fail when they invent prices, services, or technical capabilities. At **Salisdev**, we solve this with database-grounded prompt orchestration in **Laravel 12**.\n\n### 1. Dynamic Context Injection\nOn every `POST /api/chat` request, Laravel queries active records from `portfolios` and `ai_knowledge_bases` and constructs a strict system instruction. Updating a project or pricing rule in the Admin CMS updates the AI instantly—no model retraining required.\n\n### 2. Quad-Lingual Support (EN, TET, PT, ID)\nBy instructing Gemini to mirror the visitor's language while adhering to verified facts, businesses in Timor-Leste can serve English, Tetum, Portuguese, and Indonesian visitors 24/7.\n\n### 3. Security & Rate Limiting\nKeep `GEMINI_API_KEY` strictly server-side in `.env`, protect endpoints with CSRF verification and `throttle:20,1`, and always implement graceful fallback handling.",
                'tags' => ['Gemini API', 'Laravel 12', 'RAG', 'AI Automation'],
                'read_time_minutes' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'blog_category_id' => $categoryMap['network'],
                'title' => 'Integrating ZKTeco Biometric Terminals with MikroTik VLANs & Laravel Dashboards',
                'slug' => 'integrating-zkteco-biometric-mikrotik-vlans-laravel',
                'excerpt' => 'A practical blueprint for isolating biometric IoT hardware on dedicated 192.168.x.x VLANs while syncing real-time attendance logs to a web dashboard.',
                'content' => "Many offices connect **ZKTeco** biometric attendance terminals directly to the same flat LAN as guest Wi-Fi—creating both security risks and unreliable manual USB exports.\n\n### 1. Dedicated IoT VLAN Segmentation\nOn **MikroTik RouterOS** or **Cisco** switches, place biometric terminals into an isolated VLAN (e.g., `VLAN 30 — 192.168.30.0/24`) with firewall rules permitting only the attendance server to communicate over TCP/UDP port `4370`.\n\n### 2. Automated Socket Polling & Deduplication\nA scheduled Laravel service polls terminal attendance logs, deduplicates clock-in/clock-out punches, and calculates shift anomalies in real time.\n\n### 3. Dual-WAN Failover\nFor multi-branch organizations, configuring dual-WAN failover ensures branch attendance data syncs seamlessly to headquarters even when the primary ISP drops.",
                'tags' => ['ZKTeco', 'MikroTik', 'VLAN', 'Network Engineering'],
                'read_time_minutes' => 7,
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'blog_category_id' => $categoryMap['cybersecurity'],
                'title' => 'OWASP Top 10 & Production cPanel/Linux Hardening Checklist for Laravel Apps',
                'slug' => 'owasp-top-10-cpanel-linux-hardening-laravel',
                'excerpt' => 'Essential security practices for deploying Laravel applications on shared/cloud cPanel and Linux servers without exposing sensitive credentials.',
                'content' => "Deploying a modern web application is only half the job—hardening the server and application layer against real-world attacks is what keeps production resilient.\n\n### 1. Keep Core Files Outside `public_html`\nAlways store `.env`, `vendor/`, `app/`, and `storage/` outside `public_html` so a misconfigured web server can never leak environment secrets.\n\n### 2. HTTP Security Headers & WAF\nConfigure `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, strict HTTPS/AutoSSL, ModSecurity WAF, and rate limiting on authentication and API endpoints.\n\n### 3. OWASP Remediation Routine\nEnforce parameterized Eloquent queries, strict CSRF protection, input validation, least-privilege MySQL accounts, and automated encrypted off-site backups.",
                'tags' => ['OWASP', 'Cybersecurity', 'cPanel', 'Linux Hardening'],
                'read_time_minutes' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
