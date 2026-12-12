<?php

namespace Database\Seeders;

use App\Models\AiKnowledgeBase;
use App\Models\Portfolio;
use App\Models\ServicePillar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class ServicePillarSeeder extends Seeder
{
    public function run(): void
    {
        $pillars = [
            [
                'slug' => 'build-ai-software',
                'pillar_tag' => 'BUILD',
                'title' => 'AI Software & Intelligent Application Engineering',
                'subtitle' => 'Core Digital Products & User-Facing Intelligence',
                'description' => 'Custom AI-powered software, native & cross-platform Android/iOS mobile ecosystems, enterprise Laravel web platforms, and grounded LLM/RAG integrations.',
                'capabilities' => [
                    'Android & iOS Apps (Flutter, Kotlin, Swift)',
                    'Custom Gemini LLM & RAG Chatbots',
                    'Enterprise Laravel & MySQL Platforms',
                    'Intelligent Data & Analytics Dashboards',
                ],
                'translations' => [
                    'tet' => [
                        'title' => 'Software AI & Enjeñaria Aplikasaun Intelijente',
                        'subtitle' => 'Produtu Dijitál & Intelijénsia ba Uzuáriu',
                        'description' => 'Software AI, aplikasaun móvel Android & iOS (Flutter, Kotlin, Swift), plataforma web empreza Laravel, no integrasaun LLM/RAG.',
                        'cta_text' => 'Haree Projetu Build',
                    ],
                    'pt' => [
                        'title' => 'Software de IA & Engenharia de Aplicações',
                        'subtitle' => 'Produtos Digitais & Inteligência Aplicada',
                        'description' => 'Software com IA, ecossistemas móveis Android/iOS (Flutter, Kotlin, Swift), plataformas empresariais Laravel e integrações LLM/RAG.',
                        'cta_text' => 'Ver Projetos Build',
                    ],
                    'id' => [
                        'title' => 'Software AI & Rekayasa Aplikasi Cerdas',
                        'subtitle' => 'Produk Digital Inti & Kecerdasan Aplikasi',
                        'description' => 'Pengembangan software berbasis AI, aplikasi mobile Android/iOS (Flutter, Kotlin, Swift), platform web enterprise Laravel, dan integrasi LLM/RAG.',
                        'cta_text' => 'Lihat Proyek Build',
                    ],
                ],
                'icon' => 'fa-solid fa-cubes',
                'cta_text' => 'Explore Build Projects',
                'cta_action' => 'filter_portfolio',
                'cta_param' => 'mobile',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'run-automation-network',
                'pillar_tag' => 'RUN',
                'title' => 'AI Automation Workflow & Resilient Network Infrastructure',
                'subtitle' => 'Continuous Operations, Connectivity & Execution',
                'description' => 'End-to-end AI workflow automation (API orchestration, smart bots, biometric/IoT pipelines) unified with high-availability MikroTik/Cisco routing, VLANs, and cloud operations.',
                'capabilities' => [
                    'AI Workflow & API Orchestration',
                    'MikroTik & Cisco Routing, Switching & VLANs',
                    'ZKTeco Biometric / IoT LAN-to-Web Pipelines',
                    'Cloud, Docker & cPanel/Linux Operations',
                ],
                'translations' => [
                    'tet' => [
                        'title' => 'Automasaun Workflow AI & Infraestrutura Rede',
                        'subtitle' => 'Operasaun Kontínuu, Konektividade & Ezekusaun',
                        'description' => 'Automasaun servisu AI, orquestrasaun API, pipeline biométriku ZKTeco/IoT, no arkitetura rede MikroTik/Cisco VLAN & cloud.',
                        'cta_text' => 'Husu AI kona-ba Automasaun',
                    ],
                    'pt' => [
                        'title' => 'Automação de Fluxos de IA & Infraestrutura de Rede',
                        'subtitle' => 'Operações Contínuas, Conectividade & Execução',
                        'description' => 'Orquestração de APIs e workflows de IA, pipelines biométricos ZKTeco/IoT e engenharia de redes MikroTik/Cisco com VLANs e cloud.',
                        'cta_text' => 'Perguntar à IA sobre Automação',
                    ],
                    'id' => [
                        'title' => 'Otomasi Workflow AI & Infrastruktur Jaringan Tangguh',
                        'subtitle' => 'Operasi Berkelanjutan, Konektivitas & Eksekusi',
                        'description' => 'Otomasi workflow AI (orkestrasi API, n8n, bot cerdas, pipeline biometrik ZKTeco/IoT) dipadukan dengan jaringan Fortinet/Cisco/MikroTik, VLAN, dan operasi cloud.',
                        'cta_text' => 'Tanya AI tentang Otomasi',
                    ],
                ],
                'icon' => 'fa-solid fa-diagram-project',
                'cta_text' => 'Ask AI About Automation',
                'cta_action' => 'open_ai',
                'cta_param' => 'How do you combine AI workflow automation with enterprise network infrastructure?',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'secure-cybersecurity',
                'pillar_tag' => 'SECURE',
                'title' => 'Cybersecurity Engineering & Infrastructure Hardening',
                'subtitle' => 'End-to-End Protection for Software & Networks',
                'description' => 'Proactive web application penetration testing (OWASP), firewall/WAF architecture, Linux & cPanel server hardening, SSL/TLS enforcement, and continuous threat mitigation.',
                'capabilities' => [
                    'OWASP Top 10 Penetration Testing & Audits',
                    'Zero-Trust VLAN & Firewall / WAF Defense',
                    'Linux, cPanel & aaPanel Server Hardening',
                    'SSL/TLS Enforcement, RBAC & Audit Trails',
                ],
                'translations' => [
                    'tet' => [
                        'title' => 'Enjeñaria Seguransa Siber & Hardening',
                        'subtitle' => 'Protesaun ba Software & Rede Empreza',
                        'description' => 'Teste penetrasaun web (OWASP), firewall/WAF, hardening servidór Linux/cPanel, SSL/TLS, no mitigasaun ameasa kontínuu.',
                        'cta_text' => 'Haree Projetu Seguransa',
                    ],
                    'pt' => [
                        'title' => 'Engenharia de Cibersegurança & Hardening',
                        'subtitle' => 'Proteção Completa para Software e Redes',
                        'description' => 'Testes de penetração web (OWASP), arquitetura firewall/WAF, hardening Linux/cPanel, SSL/TLS e mitigação contínua de ameaças.',
                        'cta_text' => 'Ver Projetos de Segurança',
                    ],
                    'id' => [
                        'title' => 'Rekayasa Keamanan Siber & Hardening Infrastruktur',
                        'subtitle' => 'Perlindungan Menyeluruh Software & Jaringan',
                        'description' => 'Pengujian penetrasi web (OWASP), arsitektur firewall/WAF Cloudflare & Fortinet, hardening server Linux/cPanel, SSL/TLS, kontrol akses, dan mitigasi ancaman.',
                        'cta_text' => 'Lihat Proyek Keamanan',
                    ],
                ],
                'icon' => 'fa-solid fa-shield-halved',
                'cta_text' => 'View Security Work',
                'cta_action' => 'filter_portfolio',
                'cta_param' => 'network_security',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($pillars as $pillar) {
            ServicePillar::updateOrCreate(['slug' => $pillar['slug']], $pillar);
        }

        // Sync unified Build -> Run -> Secure architecture into Gemini AI Knowledge Base (idempotent)
        AiKnowledgeBase::updateOrCreate(
            ['topic' => 'Three Interconnected Service Pillars - Build, Run, Secure'],
            [
                'content' => 'Salisdev delivers technology as three interconnected digital pillars forming a continuous Build -> Run -> Secure feedback loop: (1) BUILD — AI Software & Intelligent Application Engineering (Android/iOS apps with Flutter/Kotlin/Swift, enterprise Laravel platforms, and grounded Gemini LLM/RAG systems); (2) RUN — AI Automation Workflow Development & Resilient Network Infrastructure (API orchestration, automated reporting, smart bots, ZKTeco biometric/IoT pipelines, MikroTik/Cisco routing, VLANs, and cloud/cPanel operations); (3) SECURE — Cybersecurity Engineering & Infrastructure Hardening (OWASP Top 10 penetration testing, WAF/firewall defense, Linux/cPanel server hardening, SSL/TLS enforcement, and continuous threat mitigation). Together, SECURE protects both the intelligent software (BUILD) and operational workflows/networks (RUN), feeding telemetry back to continuously improve the ecosystem.',
                'is_active' => true,
            ]
        );

        // Map existing portfolios to Build / Run / Secure pillars without changing category filters
        $pillarMapping = [
            'prontu-servi-super-app' => ['BUILD', 'RUN'],
            'salisdev-ai-knowledge-assistant' => ['BUILD', 'RUN', 'SECURE'],
            'zkteco-biometric-network-dashboard' => ['RUN', 'SECURE'],
            'enterprise-network-web-security-hardening' => ['RUN', 'SECURE'],
            'koperativa-mediru-digital-platforms' => ['BUILD', 'SECURE'],
            'lolucloud-devsecops-hosting-portal' => ['BUILD', 'RUN', 'SECURE'],
        ];

        foreach ($pillarMapping as $slug => $tags) {
            Portfolio::where('slug', $slug)->update(['pillars' => $tags]);
        }

        Cache::forget('salisdev.homepage_data');
    }
}
