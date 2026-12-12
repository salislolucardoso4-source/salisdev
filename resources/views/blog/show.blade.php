<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->meta_title ?: $post->title }} — SalisDev Blog</title>
    <meta name="description" content="{{ $post->meta_description ?: $post->excerpt }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->meta_title ?: $post->title }}">
    <meta property="og:description" content="{{ $post->meta_description ?: $post->excerpt }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($post->cover_image)
        <meta property="og:image" content="{{ asset('storage/' . ltrim($post->cover_image, '/')) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.10.0/styles/atom-one-dark.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0B0F19; color: #CBD5E1; line-height: 1.8; }
        h1, h2, h3, h4 { color: #F9FAFB; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .cyber-nav { background: rgba(11, 15, 25, 0.88); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(6, 182, 212, 0.22); }
        .cyber-card { background: #111827; border: 1px solid rgba(6, 182, 212, 0.22); border-radius: 1rem; }
        .eyebrow { display: inline-flex; align-items: center; gap: 0.45rem; font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.08em; color: #06B6D4; background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.3); padding: 0.35rem 0.85rem; border-radius: 999px; text-decoration: none; }
        .tech-badge { font-family: 'JetBrains Mono', monospace; font-size: 0.74rem; color: #BAE6FD; background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.24); padding: 0.24rem 0.6rem; border-radius: 0.4rem; }
        .article-body h2, .article-body h3 { margin-top: 1.8rem; margin-bottom: 0.75rem; font-weight: 700; color: #F8FAFC; }
        .article-body code { background: #0B0F19; color: #38BDF8; padding: 0.15rem 0.4rem; border-radius: 0.3rem; font-family: 'JetBrains Mono', monospace; font-size: 0.88em; }
        .article-body p { margin-bottom: 1.15rem; }
        .btn-cyber { background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712; font-weight: 600; border: none; }
        .btn-cyber-outline { background: rgba(6, 182, 212, 0.08); color: #E0F2FE; border: 1px solid rgba(6, 182, 212, 0.5); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top cyber-nav py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="38" style="width: auto;">
                <span class="fs-5">Salis<span style="color: #06B6D4;">Dev</span></span>
            </a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @include('partials.top-social-bar')
                <a href="{{ route('blog.index') }}" class="btn btn-sm btn-cyber-outline">
                    <i class="fa-solid fa-arrow-left me-1"></i>{{ __('messages.blog_all_articles') }}
                </a>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container" style="max-width: 880px;">
            <article class="cyber-card p-4 p-md-5 mb-5">
                <div class="mb-3">
                    <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="eyebrow">
                        <i class="{{ $post->category->icon ?? 'fa-solid fa-code' }}"></i>
                        {{ $post->category->name }}
                    </a>
                </div>

                <h1 class="display-6 fw-bold mb-3">{{ $post->title }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-3 small font-mono text-secondary pb-4 mb-4 border-bottom border-secondary border-opacity-25">
                    <span><i class="fa-solid fa-user-astronaut text-info me-1"></i>Salistiao Alfaya Cardoso</span>
                    <span><i class="fa-regular fa-calendar text-info me-1"></i>{{ optional($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                    <span><i class="fa-regular fa-clock text-info me-1"></i>{{ $post->read_time_minutes }} {{ __('messages.blog_min_read') }}</span>
                    <span><i class="fa-regular fa-eye text-info me-1"></i>{{ number_format($post->views) }} views</span>
                </div>

                @if ($post->cover_image)
                    <img src="{{ asset('storage/' . ltrim($post->cover_image, '/')) }}" alt="{{ $post->title }}" class="img-fluid rounded-3 mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                @endif

                <div class="article-body">
                    {!! \Illuminate\Support\Str::markdown($post->content, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}
                </div>

                @if (is_array($post->tags) && count($post->tags) > 0)
                    <div class="d-flex flex-wrap gap-2 pt-4 mt-4 border-top border-secondary border-opacity-25">
                        @foreach ($post->tags as $tag)
                            <span class="tech-badge">#{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif

                <!-- Configurable Social Share Bar -->
                @php
                    $shareCfg = \App\Models\SiteSetting::allCached();
                    $shareEnabled = ($shareCfg['blog_share_enabled'] ?? '1') === '1';
                    $shareUrl = urlencode(url()->current());
                    $shareTitle = urlencode($post->title);
                @endphp
                @if ($shareEnabled)
                    <div class="mt-4 pt-4 border-top border-secondary border-opacity-25">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div class="small font-mono text-info text-uppercase">
                                <i class="fa-solid fa-share-nodes me-2"></i>Share This Article
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                @if (($shareCfg['blog_share_whatsapp'] ?? '1') === '1')
                                    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success">
                                        <i class="fa-brands fa-whatsapp me-1"></i>WhatsApp
                                    </a>
                                @endif
                                @if (($shareCfg['blog_share_facebook'] ?? '1') === '1')
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                        <i class="fa-brands fa-facebook-f me-1"></i>Facebook
                                    </a>
                                @endif
                                @if (($shareCfg['blog_share_x'] ?? '1') === '1')
                                    <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light">
                                        <i class="fa-brands fa-x-twitter me-1"></i>X
                                    </a>
                                @endif
                                @if (($shareCfg['blog_share_linkedin'] ?? '1') === '1')
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-info">
                                        <i class="fa-brands fa-linkedin-in me-1"></i>LinkedIn
                                    </a>
                                @endif
                                @if (($shareCfg['blog_share_telegram'] ?? '1') === '1')
                                    <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-info">
                                        <i class="fa-brands fa-telegram me-1"></i>Telegram
                                    </a>
                                @endif
                                @if (($shareCfg['blog_share_copy'] ?? '1') === '1')
                                    <button type="button" id="copyArticleLinkBtn" class="btn btn-sm btn-cyber-outline"
                                            onclick="navigator.clipboard.writeText(window.location.href).then(() => { this.innerHTML = '<i class=\'fa-solid fa-check me-1 text-success\'></i>Copied!'; setTimeout(() => { this.innerHTML = '<i class=\'fa-regular fa-copy me-1\'></i>Copy Link'; }, 2000); })">
                                        <i class="fa-regular fa-copy me-1"></i>Copy Link
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- CTA Box -->
                <div class="mt-5 p-4 rounded-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                     style="background: rgba(6, 182, 212, 0.08); border: 1px solid rgba(6, 182, 212, 0.3);">
                    <div>
                        <div class="fw-bold text-white">Need help implementing {{ $post->category->name }}?</div>
                        <div class="small text-secondary">Discuss your architecture directly with Salistiao Alfaya Cardoso in Dili, Timor-Leste.</div>
                    </div>
                    <a href="https://wa.me/67078743386?text={{ urlencode('Hello Salistiao, I just read your article "' . $post->title . '" on salisdev.com and would like to discuss a project.') }}"
                       target="_blank" rel="noopener noreferrer" class="btn btn-success flex-shrink-0">
                        <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp +670 7874 3386
                    </a>
                </div>
            </article>

            @if ($relatedPosts->isNotEmpty())
                <section>
                    <h2 class="h5 fw-bold mb-3">Related in {{ $post->category->name }}</h2>
                    <div class="row g-3">
                        @foreach ($relatedPosts as $rel)
                            <div class="col-md-4">
                                <a href="{{ route('blog.show', $rel->slug) }}" class="cyber-card p-3 d-block text-decoration-none h-100">
                                    <div class="small font-mono text-info mb-1">{{ optional($rel->published_at ?? $rel->created_at)->format('M d, Y') }}</div>
                                    <div class="fw-semibold text-white small">{{ $rel->title }}</div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.10.0/highlight.min.js"></script>
    <script>document.addEventListener('DOMContentLoaded', () => hljs.highlightAll());</script>
</body>
</html>
