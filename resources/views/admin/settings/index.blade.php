@extends('admin.layout')

@section('title', 'Site Appearance, Social Media, Blog Share & AI Sync')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="row g-4">
                <!-- Left Column: Brand & Social Media Links -->
                <div class="col-lg-6">
                    <h2 class="h6 fw-bold text-info mb-3"><i class="fa-solid fa-globe me-2"></i>Brand & Live Status</h2>
                    <div class="mb-3">
                        <label class="form-label small">Brand Tagline</label>
                        <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="form-control">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small">Live System Status Badge Text</label>
                        <input type="text" name="system_status_text" value="{{ $settings['system_status_text'] ?? 'All Systems & APIs Operational' }}" class="form-control">
                    </div>

                    <h2 class="h6 fw-bold text-info mb-3"><i class="fa-solid fa-share-nodes me-2"></i>Social Media Links (Top Bar & Footer)</h2>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="show_top_social_links" value="1" id="show_top_social_links" class="form-check-input" {{ ($settings['show_top_social_links'] ?? '1') === '1' ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="show_top_social_links">Show Social Media Links in Top Bar</label>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-github me-1"></i>GitHub URL</label>
                            <input type="url" name="github_url" value="{{ $settings['github_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://github.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-linkedin me-1 text-info"></i>LinkedIn URL</label>
                            <input type="url" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-facebook me-1 text-primary"></i>Facebook URL</label>
                            <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-instagram me-1 text-danger"></i>Instagram URL</label>
                            <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-x-twitter me-1"></i>X (Twitter) URL</label>
                            <input type="url" name="x_url" value="{{ $settings['x_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://x.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-youtube me-1 text-danger"></i>YouTube URL</label>
                            <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://youtube.com/@...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-tiktok me-1"></i>TikTok URL</label>
                            <input type="url" name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}" class="form-control form-control-sm" placeholder="https://tiktok.com/@...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small"><i class="fa-brands fa-whatsapp me-1 text-success"></i>WhatsApp (digits only)</label>
                            <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '67078743386' }}" class="form-control form-control-sm" placeholder="67078743386">
                        </div>
                        <div class="col-12">
                            <label class="form-label small"><i class="fa-solid fa-envelope me-1"></i>Security / Contact Email</label>
                            <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'admin@salisdev.com' }}" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <!-- Right Column: Blog Share Controls, SEO & Toggles -->
                <div class="col-lg-6">
                    <h2 class="h6 fw-bold text-info mb-3"><i class="fa-solid fa-paper-plane me-2"></i>Blog Share to Social Media</h2>
                    <div class="p-3 rounded-3 mb-4" style="background: rgba(6, 182, 212, 0.06); border: 1px solid rgba(6, 182, 212, 0.22);">
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="blog_share_enabled" value="1" id="blog_share_enabled" class="form-check-input" {{ ($settings['blog_share_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="blog_share_enabled">Enable Social Share Buttons on Blog Articles</label>
                        </div>
                        <div class="row g-2 ps-2 mt-1">
                            @foreach ([
                                'blog_share_whatsapp' => 'WhatsApp',
                                'blog_share_facebook' => 'Facebook',
                                'blog_share_x' => 'X (Twitter)',
                                'blog_share_linkedin' => 'LinkedIn',
                                'blog_share_telegram' => 'Telegram',
                                'blog_share_copy' => 'Copy Link Button',
                            ] as $key => $label)
                                <div class="col-6">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" name="{{ $key }}" value="1" id="{{ $key }}" class="form-check-input" {{ ($settings[$key] ?? '1') === '1' ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="{{ $key }}">{{ $label }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <h2 class="h6 fw-bold text-info mb-3"><i class="fa-solid fa-magnifying-glass me-2"></i>SEO Metadata</h2>
                    <div class="mb-3">
                        <label class="form-label small">Default SEO Title</label>
                        <input type="text" name="seo_title" value="{{ $settings['seo_title'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small">Default SEO Description</label>
                        <textarea name="seo_description" rows="2" class="form-control form-control-sm">{{ $settings['seo_description'] ?? '' }}</textarea>
                    </div>

                    <h2 class="h6 fw-bold text-info mb-3"><i class="fa-solid fa-sliders me-2"></i>AI Brain Auto-Sync & Section Toggles</h2>
                    <div class="d-flex flex-column gap-2">
                        @foreach ([
                            'ai_auto_sync_portfolios' => 'Auto-Sync Published Portfolios into Gemini AI Context',
                            'ai_auto_sync_blogs' => 'Auto-Sync Published Blog Articles into Gemini AI Context',
                            'section_show_pricing' => 'Show Service & Engagement Models Section',
                            'section_show_partners' => 'Show Strategic Partners Strip',
                            'section_show_testimonials' => 'Show Verified Testimonials Section',
                            'section_show_blog' => 'Show Latest Blog Insights on Homepage',
                        ] as $key => $label)
                            <div class="form-check form-switch">
                                <input type="checkbox" name="{{ $key }}" value="1" id="{{ $key }}" class="form-check-input" {{ ($settings[$key] ?? '1') === '1' ? 'checked' : '' }}>
                                <label class="form-check-label small" for="{{ $key }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                <button type="submit" class="btn btn-cyber px-4"><i class="fa-solid fa-floppy-disk me-2"></i>Save All Settings</button>
            </div>
        </form>
    </div>
@endsection
