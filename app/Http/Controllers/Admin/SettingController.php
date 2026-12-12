<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\AuditService;
use App\Services\PortfolioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(protected PortfolioService $portfolioService) {}

    public function index(): View
    {
        $settings = SiteSetting::allCached();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $textKeys = [
            'site_tagline' => 'general',
            'system_status_text' => 'general',
            'github_url' => 'social',
            'linkedin_url' => 'social',
            'facebook_url' => 'social',
            'instagram_url' => 'social',
            'x_url' => 'social',
            'youtube_url' => 'social',
            'tiktok_url' => 'social',
            'whatsapp_number' => 'social',
            'contact_email' => 'social',
            'seo_title' => 'seo',
            'seo_description' => 'seo',
        ];

        foreach ($textKeys as $key => $group) {
            SiteSetting::setValue($key, trim((string) $request->input($key, '')), $group);
        }

        $toggleKeys = [
            'show_top_social_links' => 'social',
            'blog_share_enabled' => 'blog_share',
            'blog_share_whatsapp' => 'blog_share',
            'blog_share_facebook' => 'blog_share',
            'blog_share_x' => 'blog_share',
            'blog_share_linkedin' => 'blog_share',
            'blog_share_telegram' => 'blog_share',
            'blog_share_copy' => 'blog_share',
            'ai_auto_sync_portfolios' => 'ai',
            'ai_auto_sync_blogs' => 'ai',
            'section_show_pricing' => 'sections',
            'section_show_partners' => 'sections',
            'section_show_testimonials' => 'sections',
            'section_show_blog' => 'sections',
        ];

        foreach ($toggleKeys as $key => $group) {
            SiteSetting::setValue($key, $request->boolean($key) ? '1' : '0', $group);
        }

        $this->portfolioService->clearCache();
        AuditService::record('settings.updated', 'SiteSetting', null);

        return back()->with('success', 'Site settings, Social Media links, Blog Share buttons, and AI sync preferences saved.');
    }
}
