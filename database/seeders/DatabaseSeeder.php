<?php

namespace Database\Seeders;

use App\Models\AiKnowledgeBase;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User for Salisdev CMS
        User::updateOrCreate(
            ['email' => 'admin@salisdev.com'],
            [
                'name' => 'Salistiao Alfaya Cardoso',
                'password' => Hash::make('Salisdev@2026'),
                'email_verified_at' => now(),
            ]
        );

        // Pre-populated Salisdev Portfolios
        $portfolios = [
            [
                'title' => 'Prontu Servi (Super App)',
                'slug' => 'prontu-servi-super-app',
                'category' => 'mobile',
                'summary' => 'Android & iOS multi-service ride-hailing, express delivery, and on-demand marketplace engineered for Timor-Leste.',
                'challenge' => 'Urban mobility and local delivery in Dili lacked a unified, low-bandwidth mobile platform capable of real-time GPS driver dispatch, multi-role wallets, and reliable offline recovery.',
                'solution' => 'Architected a Flutter cross-platform mobile client paired with native Android/iOS background location services, WebSocket live driver tracking, and a Laravel REST API backend with queue-driven dispatch.',
                'tech_stack' => ['Flutter', 'Kotlin', 'Swift', 'Laravel API', 'WebSockets', 'Google Maps'],
                'thumbnail' => null,
                'live_url' => 'https://salisdev.com',
                'github_url' => 'https://github.com/salislolucardoso4-source',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Salisdev AI & Enterprise Knowledge Assistant',
                'slug' => 'salisdev-ai-knowledge-assistant',
                'category' => 'ai',
                'summary' => 'Context-aware Gemini-powered RAG chatbot & workflow automation engine with dynamic database grounding and lead capture.',
                'challenge' => 'Businesses needed an accurate 24/7 multilingual assistant (English, Tetum, Portuguese, Indonesian) that answers strictly from verified company data without hallucinating prices or capabilities.',
                'solution' => 'Built a Laravel 12 + Google Gemini 2.5 Flash orchestration layer with dynamic system-prompt injection from MySQL knowledge bases, rate limiting, CSRF security, and automated lead extraction.',
                'tech_stack' => ['Gemini 2.5 Flash', 'Laravel 12', 'RAG', 'Alpine.js', 'MySQL', 'REST API'],
                'thumbnail' => null,
                'live_url' => 'https://salisdev.com',
                'github_url' => 'https://github.com/salislolucardoso4-source',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'ZKTeco Biometric Attendance & Local Network Dashboard',
                'slug' => 'zkteco-biometric-network-dashboard',
                'category' => 'network_security',
                'summary' => 'Direct hardware-to-web IP integration (192.168.x.x) bridging ZKTeco biometric terminals with real-time HR attendance analytics.',
                'challenge' => 'Organizations struggled with manual USB attendance exports, desynchronized branch clocks, and insecure flat LANs exposing biometric devices to unauthorized access.',
                'solution' => 'Designed a segmented VLAN architecture over MikroTik routers with TCP/UDP socket polling to ZKTeco terminals, automated attendance syncing, shift anomaly alerts, and role-based web dashboards.',
                'tech_stack' => ['ZKTeco SDK', 'MikroTik', 'VLAN', 'PHP / Laravel', 'TCP/IP Sockets', 'MySQL'],
                'thumbnail' => null,
                'live_url' => null,
                'github_url' => 'https://github.com/salislolucardoso4-source',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Enterprise Network & Web Security Hardening',
                'slug' => 'enterprise-network-web-security-hardening',
                'category' => 'network_security',
                'summary' => 'End-to-end MikroTik & Cisco enterprise routing, firewall segmentation, Linux server hardening, and OWASP penetration testing.',
                'challenge' => 'Mission-critical web portals and corporate LANs faced brute-force attacks, misconfigured firewall rules, weak SSL/TLS ciphers, and single points of ISP failure.',
                'solution' => 'Implemented dual-WAN failover on MikroTik/Cisco, zero-trust VLAN isolation, OWASP Top 10 remediation, ModSecurity WAF + Fail2Ban on Linux/cPanel/aaPanel, and automated off-site encrypted backups.',
                'tech_stack' => ['MikroTik', 'Cisco', 'OWASP', 'Linux Hardening', 'WAF / SSL', 'Docker'],
                'thumbnail' => null,
                'live_url' => null,
                'github_url' => 'https://github.com/salislolucardoso4-source',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Koperativa & MEDIRU Digital Platforms',
                'slug' => 'koperativa-mediru-digital-platforms',
                'category' => 'web',
                'summary' => 'Full-stack Laravel enterprise platforms powering cooperative finance (koperativa.salisdev.com) and digital commerce (merkadu.salisdev.com).',
                'challenge' => 'Local cooperatives and multi-vendor merchants relied on fragmented spreadsheets, causing reconciliation errors, slow reporting, and limited digital reach.',
                'solution' => 'Engineered modular Laravel applications with double-entry ledger audit trails, role-based access control, automated PDF/Excel financial reporting, and cPanel-optimized high-speed deployment.',
                'tech_stack' => ['Laravel', 'MySQL 8', 'Bootstrap 5', 'Alpine.js', 'cPanel', 'REST API'],
                'thumbnail' => null,
                'live_url' => 'https://koperativa.salisdev.com',
                'github_url' => 'https://github.com/salislolucardoso4-source',
                'is_featured' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($portfolios as $item) {
            Portfolio::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Pre-populated AI Knowledge Base
        $knowledge = [
            [
                'topic' => 'Founder Bio & Identity',
                'content' => 'Salistiao Alfaya Cardoso is the founder of Salisdev (salisdev.com), based in Dili, Timor-Leste. He is an Android & iOS Developer, Artificial Intelligence Engineer, and Network & Security Specialist serving clients across Timor-Leste and internationally.',
                'is_active' => true,
            ],
            [
                'topic' => 'Core Services & Technical Capabilities',
                'content' => '1) Android & iOS Mobile Apps: Flutter, Kotlin, Swift, REST/WebSocket APIs, real-time GPS apps. 2) Artificial Intelligence: Google Gemini API integrations, RAG chatbots, enterprise workflow automation, predictive analytics. 3) Network Engineering: MikroTik & Cisco routing/switching, VLAN segmentation, dual-WAN failover, ZKTeco biometric IP integration (192.168.x.x). 4) Cybersecurity & Cloud: OWASP web penetration testing, Linux/cPanel/aaPanel hardening, Docker, SSL/WAF management. 5) Enterprise Web: Full-stack Laravel 12 & MySQL systems.',
                'is_active' => true,
            ],
            [
                'topic' => 'Pricing & Engagement Guidelines',
                'content' => 'Project pricing depends on technical scope, integrations, and timeline. Typical engagement models include Fixed-Scope Project Delivery, Dedicated Retainer for Network/Server Security, and Technical Architecture Consulting. Always invite interested visitors to share their Name, Email or WhatsApp, and Project Scope so Salistiao can prepare a tailored proposal.',
                'is_active' => true,
            ],
            [
                'topic' => 'Contact Information & Languages',
                'content' => 'Official Website: https://salisdev.com | Direct WhatsApp: +670 7874 3386 | GitHub: https://github.com/salislolucardoso4-source | Location: Dili, Timor-Leste. Supported languages: English, Tetum (TET), Portuguese (PT), and Bahasa Indonesia (ID). Reply in the same language the visitor uses.',
                'is_active' => true,
            ],
        ];

        foreach ($knowledge as $kb) {
            AiKnowledgeBase::updateOrCreate(['topic' => $kb['topic']], $kb);
        }

        $this->call([
            BlogSeeder::class,
            EnterpriseUpgradeSeeder::class,
            HeroSliderSeeder::class,
            ServicePillarSeeder::class,
            DummyContentSeeder::class,
            CvSeeder::class,
        ]);
    }
}
