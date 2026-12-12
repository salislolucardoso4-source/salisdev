<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class EnterpriseUpgradeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Strategic Partners & Institutions
        $partners = [
            ['name' => 'MDRHC', 'category' => 'Government / Institution', 'website_url' => 'https://salisdev.com', 'sort_order' => 1],
            ['name' => 'CS Networking Specialist', 'category' => 'Network Infrastructure', 'website_url' => 'https://salisdev.com', 'sort_order' => 2],
            ['name' => 'Lolucloud', 'category' => 'Cloud & Hosting Partner', 'website_url' => 'https://salisdev.com', 'sort_order' => 3],
            ['name' => 'Genny Legal Office', 'category' => 'Legal & Advisory', 'website_url' => 'https://salisdev.com', 'sort_order' => 4],
            ['name' => 'Prontu Servi', 'category' => 'Mobility & Delivery Super App', 'website_url' => 'https://salisdev.com', 'sort_order' => 5],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(['name' => $partner['name']], array_merge($partner, ['is_active' => true]));
        }

        // 2. Verified Client Testimonials
        $testimonials = [
            [
                'client_name' => 'Operations Director',
                'role' => 'Head of Mobility Operations',
                'organization' => 'Prontu Servi Timor-Leste',
                'project_tag' => 'Mobile Super App',
                'rating' => 5,
                'quote' => 'Salistiao engineered our Android and iOS dispatch platform with remarkable reliability even on low-bandwidth connections in Dili. Real-time tracking and driver settlement now run effortlessly.',
                'sort_order' => 1,
            ],
            [
                'client_name' => 'IT Infrastructure Lead',
                'role' => 'Senior Systems Administrator',
                'organization' => 'CS Networking Specialist',
                'project_tag' => 'Network & Security',
                'rating' => 5,
                'quote' => 'Our MikroTik VLAN segmentation, dual-WAN failover, and ZKTeco biometric attendance dashboard eliminated manual exports and hardened our entire office network against unauthorized access.',
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Managing Partner',
                'role' => 'Executive Director',
                'organization' => 'Koperativa & Enterprise Partners',
                'project_tag' => 'Enterprise Web & AI',
                'rating' => 5,
                'quote' => 'From double-entry financial reporting to our custom Gemini AI assistant, Salisdev delivers clean architecture, responsive support, and deep understanding of local Timor-Leste operations.',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['organization' => $t['organization'], 'client_name' => $t['client_name']],
                array_merge($t, ['is_active' => true])
            );
        }

        // 3. Populate Impact Metrics on existing seeded portfolios
        $metricsBySlug = [
            'prontu-servi-super-app' => [
                ['label' => 'GPS Dispatch Latency', 'value' => '< 280ms'],
                ['label' => 'API Uptime', 'value' => '99.94%'],
                ['label' => 'Platforms', 'value' => 'Android & iOS'],
            ],
            'salisdev-ai-knowledge-assistant' => [
                ['label' => 'Avg Response Time', 'value' => '1.1s'],
                ['label' => 'Languages', 'value' => '4 (EN/TET/PT/ID)'],
                ['label' => 'Hallucination Rate', 'value' => 'Grounded DB'],
            ],
            'zkteco-biometric-network-dashboard' => [
                ['label' => 'Manual Export Time', 'value' => '-95%'],
                ['label' => 'VLAN Isolation', 'value' => 'Zero-Trust'],
                ['label' => 'Sync Interval', 'value' => 'Real-Time'],
            ],
            'enterprise-network-web-security-hardening' => [
                ['label' => 'OWASP Critical Risks', 'value' => '0 Remaining'],
                ['label' => 'WAN Failover', 'value' => '< 3 sec'],
                ['label' => 'SSL / TLS Grade', 'value' => 'A+'],
            ],
            'koperativa-mediru-digital-platforms' => [
                ['label' => 'Reconciliation Speed', 'value' => '10x Faster'],
                ['label' => 'Audit Trail', 'value' => '100% Logged'],
                ['label' => 'Hosting Target', 'value' => 'cPanel Cloud'],
            ],
        ];

        foreach ($metricsBySlug as $slug => $metrics) {
            Portfolio::where('slug', $slug)->whereNull('impact_metrics')->update(['impact_metrics' => $metrics]);
        }

        // 4. Default Site Settings (CMS Editable)
        $settings = [
            ['key' => 'site_tagline', 'value' => 'Architecting Intelligent Mobile Apps, AI Automation & Resilient Networks.', 'group' => 'general'],
            ['key' => 'system_status_text', 'value' => 'All Systems & APIs Operational', 'group' => 'general'],
            ['key' => 'github_url', 'value' => 'https://github.com/salislolucardoso4-source', 'group' => 'social'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com', 'group' => 'social'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com', 'group' => 'social'],
            ['key' => 'x_url', 'value' => '', 'group' => 'social'],
            ['key' => 'youtube_url', 'value' => '', 'group' => 'social'],
            ['key' => 'tiktok_url', 'value' => '', 'group' => 'social'],
            ['key' => 'whatsapp_number', 'value' => '67078743386', 'group' => 'social'],
            ['key' => 'contact_email', 'value' => 'admin@salisdev.com', 'group' => 'social'],
            ['key' => 'show_top_social_links', 'value' => '1', 'group' => 'social'],
            ['key' => 'blog_share_enabled', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'blog_share_whatsapp', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'blog_share_facebook', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'blog_share_x', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'blog_share_linkedin', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'blog_share_telegram', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'blog_share_copy', 'value' => '1', 'group' => 'blog_share'],
            ['key' => 'seo_title', 'value' => 'Salisdev — Salistiao Alfaya Cardoso | Mobile, AI & Network Security Engineer', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Salisdev (salisdev.com) — Portfolio & AI Assistant of Salistiao Alfaya Cardoso, Android & iOS Developer, AI Engineer, and Network & Security Specialist in Dili, Timor-Leste.', 'group' => 'seo'],
            ['key' => 'ai_auto_sync_portfolios', 'value' => '1', 'group' => 'ai'],
            ['key' => 'ai_auto_sync_blogs', 'value' => '1', 'group' => 'ai'],
            ['key' => 'section_show_pricing', 'value' => '1', 'group' => 'sections'],
            ['key' => 'section_show_partners', 'value' => '1', 'group' => 'sections'],
            ['key' => 'section_show_testimonials', 'value' => '1', 'group' => 'sections'],
            ['key' => 'section_show_blog', 'value' => '1', 'group' => 'sections'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
