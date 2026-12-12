@php
    $socialCfg = \App\Models\SiteSetting::allCached();
    $showTopSocial = ($socialCfg['show_top_social_links'] ?? '1') === '1';

    $socialLinks = array_filter([
        'github' => [
            'url' => $socialCfg['github_url'] ?? '',
            'icon' => 'fa-brands fa-github',
            'label' => 'GitHub',
        ],
        'linkedin' => [
            'url' => $socialCfg['linkedin_url'] ?? '',
            'icon' => 'fa-brands fa-linkedin-in',
            'label' => 'LinkedIn',
        ],
        'facebook' => [
            'url' => $socialCfg['facebook_url'] ?? '',
            'icon' => 'fa-brands fa-facebook-f',
            'label' => 'Facebook',
        ],
        'instagram' => [
            'url' => $socialCfg['instagram_url'] ?? '',
            'icon' => 'fa-brands fa-instagram',
            'label' => 'Instagram',
        ],
        'x' => [
            'url' => $socialCfg['x_url'] ?? '',
            'icon' => 'fa-brands fa-x-twitter',
            'label' => 'X (Twitter)',
        ],
        'youtube' => [
            'url' => $socialCfg['youtube_url'] ?? '',
            'icon' => 'fa-brands fa-youtube',
            'label' => 'YouTube',
        ],
        'tiktok' => [
            'url' => $socialCfg['tiktok_url'] ?? '',
            'icon' => 'fa-brands fa-tiktok',
            'label' => 'TikTok',
        ],
        'whatsapp' => [
            'url' => ! empty($socialCfg['whatsapp_number']) ? 'https://wa.me/' . preg_replace('/\D+/', '', $socialCfg['whatsapp_number']) : '',
            'icon' => 'fa-brands fa-whatsapp',
            'label' => 'WhatsApp',
        ],
    ], fn ($item) => ! empty($item['url']));
@endphp

@if ($showTopSocial && count($socialLinks) > 0)
    <div class="d-inline-flex align-items-center gap-1 me-1 top-social-strip" aria-label="Social Media Links">
        @foreach ($socialLinks as $item)
            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
               title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}"
               class="d-inline-flex align-items-center justify-content-center rounded-circle text-decoration-none"
               style="width: 30px; height: 30px; font-size: 0.8rem; color: #94A3B8; background: rgba(17, 24, 39, 0.75); border: 1px solid rgba(6, 182, 212, 0.24); transition: all 0.2s ease;"
               onmouseover="this.style.color='#06B6D4'; this.style.borderColor='#06B6D4'; this.style.boxShadow='0 0 10px rgba(6,182,212,0.35)'"
               onmouseout="this.style.color='#94A3B8'; this.style.borderColor='rgba(6,182,212,0.24)'; this.style.boxShadow='none'">
                <i class="{{ $item['icon'] }}"></i>
            </a>
        @endforeach
    </div>
@endif
