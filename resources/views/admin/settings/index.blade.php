@extends('admin.layout')

@section('title', 'Site Appearance, SEO & AI Sync Settings')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="row g-4">
                <div class="col-lg-6">
                    <h2 class="h6 fw-bold text-info mb-3">Brand, Status & Social Links</h2>
                    <div class="mb-3">
                        <label class="form-label small">Brand Tagline</label>
                        <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Live System Status Badge Text</label>
                        <input type="text" name="system_status_text" value="{{ $settings['system_status_text'] ?? 'All Systems & APIs Operational' }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">GitHub URL</label>
                        <input type="url" name="github_url" value="{{ $settings['github_url'] ?? '' }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? '' }}" class="form-control">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small">WhatsApp Number (digits)</label>
                            <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '67078743386' }}" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Security / Contact Email</label>
                            <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'admin@salisdev.com' }}" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h2 class="h6 fw-bold text-info mb-3">SEO Metadata</h2>
                    <div class="mb-3">
                        <label class="form-label small">Default SEO Title</label>
                        <input type="text" name="seo_title" value="{{ $settings['seo_title'] ?? '' }}" class="form-control">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small">Default SEO Description</label>
                        <textarea name="seo_description" rows="3" class="form-control">{{ $settings['seo_description'] ?? '' }}</textarea>
                    </div>

                    <h2 class="h6 fw-bold text-info mb-3">AI Brain Auto-Sync & Homepage Section Toggles</h2>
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
