<?php

namespace Database\Seeders;

use App\Models\HeroSlider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class HeroSliderSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'badge_text' => 'SALISDEV • DILI, TIMOR-LESTE',
                'title' => 'Architecting Intelligent Mobile Apps, AI Automation & Resilient Networks',
                'subtitle' => 'End-to-end engineering across Android/iOS, Enterprise AI, and Cybersecurity by Salistiao Alfaya Cardoso.',
                'background_image' => null,
                'overlay_opacity' => 75,
                'primary_btn_text' => 'Explore Portfolio',
                'primary_btn_link' => '#portfolio',
                'primary_btn_action' => 'link',
                'primary_btn_param' => null,
                'secondary_btn_text' => 'Ask Salisdev AI',
                'secondary_btn_link' => null,
                'secondary_btn_action' => 'open_ai',
                'secondary_btn_param' => 'Hello! Tell me about Salistiao Alfaya Cardoso and Salisdev capabilities.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'badge_text' => 'MOBILE ECOSYSTEMS',
                'title' => 'High-Performance Native & Cross-Platform Mobile Applications',
                'subtitle' => 'From on-demand super apps (Prontu Servi) to enterprise field-data solutions engineered with Flutter, Kotlin & Swift.',
                'background_image' => null,
                'overlay_opacity' => 75,
                'primary_btn_text' => 'View Mobile Projects',
                'primary_btn_link' => '#portfolio',
                'primary_btn_action' => 'filter_portfolio',
                'primary_btn_param' => 'mobile',
                'secondary_btn_text' => 'Discuss App Idea',
                'secondary_btn_link' => null,
                'secondary_btn_action' => 'open_ai',
                'secondary_btn_param' => 'I would like to discuss building a custom Android & iOS mobile app.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'badge_text' => 'AI & LLM INTEGRATION',
                'title' => 'Custom AI Assistants, RAG Knowledge Systems & Smart Workflows',
                'subtitle' => 'Transforming organizational data into automated, 24/7 multilingual intelligent services powered by Google Gemini.',
                'background_image' => null,
                'overlay_opacity' => 75,
                'primary_btn_text' => 'Test Live AI Demo',
                'primary_btn_link' => null,
                'primary_btn_action' => 'open_ai',
                'primary_btn_param' => 'Show me how Salisdev builds custom Gemini AI assistants and RAG chatbots.',
                'secondary_btn_text' => 'AI Solutions',
                'secondary_btn_link' => '#portfolio',
                'secondary_btn_action' => 'filter_portfolio',
                'secondary_btn_param' => 'ai',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'badge_text' => 'INFRASTRUCTURE & DEFENSE',
                'title' => 'Enterprise MikroTik/Cisco Networks, Biometric IoT & Web Hardening',
                'subtitle' => 'Resilient VLAN architecture, ZKTeco hardware integration, OWASP security auditing, and Linux/cPanel server hardening.',
                'background_image' => null,
                'overlay_opacity' => 75,
                'primary_btn_text' => 'Security & Network Work',
                'primary_btn_link' => '#portfolio',
                'primary_btn_action' => 'filter_portfolio',
                'primary_btn_param' => 'network_security',
                'secondary_btn_text' => 'Request Audit',
                'secondary_btn_link' => '#contact',
                'secondary_btn_action' => 'open_ai',
                'secondary_btn_param' => 'I want to request an Enterprise Network & OWASP Security Audit.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlider::updateOrCreate(['sort_order' => $slide['sort_order']], $slide);
        }

        Cache::forget('active_hero_sliders');
    }
}
