<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.blog_title') }} — SalisDev</title>
    <meta name="description" content="{{ __('messages.blog_subtitle') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0B0F19;
            --bg-surface: #111827;
            --border-cyber: rgba(6, 182, 212, 0.22);
            --border-cyber-strong: rgba(6, 182, 212, 0.55);
            --accent-cyan: #06B6D4;
            --accent-blue: #3B82F6;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-primary); color: #9CA3AF; min-height: 100vh; }
        h1, h2, h3, h4, h5 { color: #F9FAFB; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .cyber-nav { background: rgba(11, 15, 25, 0.88); backdrop-filter: blur(16px); border-bottom: 1px solid var(--border-cyber); }
        .cyber-card { background: linear-gradient(145deg, rgba(17, 24, 39, 0.92), rgba(11, 15, 25, 0.95)); border: 1px solid var(--border-cyber); border-radius: 1rem; transition: transform 0.25s ease, border-color 0.25s ease; }
        .cyber-card:hover { transform: translateY(-4px); border-color: var(--border-cyber-strong); box-shadow: 0 18px 40px -15px rgba(6, 182, 212, 0.22); }
        .eyebrow { display: inline-flex; align-items: center; gap: 0.5rem; font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.12em; color: var(--accent-cyan); background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.28); padding: 0.35rem 0.85rem; border-radius: 999px; }
        .filter-pill { background: rgba(17, 24, 39, 0.85); color: #9CA3AF; border: 1px solid var(--border-cyber); border-radius: 999px; padding: 0.45rem 1.05rem; font-size: 0.86rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.45rem; transition: all 0.2s ease; }
        .filter-pill:hover { color: #F9FAFB; border-color: var(--accent-cyan); }
        .filter-pill.active { background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712; border-color: transparent; font-weight: 600; }
        .btn-cyber { background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712; font-weight: 600; border: none; }
        .btn-cyber-outline { background: rgba(6, 182, 212, 0.08); color: #E0F2FE; border: 1px solid var(--border-cyber-strong); }
        .btn-cyber-outline:hover { background: rgba(6, 182, 212, 0.18); color: #FFFFFF; }
        .tech-badge { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: #BAE6FD; background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.24); padding: 0.22rem 0.55rem; border-radius: 0.4rem; }
        .blog-thumb { height: 185px; border-bottom: 1px solid var(--border-cyber); border-radius: 1rem 1rem 0 0; position: relative; overflow: hidden; background: radial-gradient(circle at top right, rgba(6, 182, 212, 0.22), rgba(11, 15, 25, 0.96) 72%); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top cyber-nav py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="38" style="width: auto;">
                <span class="fs-5">Salis<span style="color: var(--accent-cyan);">Dev</span></span>
            </a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @include('partials.top-social-bar')
                <a href="{{ route('home') }}" class="btn btn-sm btn-cyber-outline">
                    <i class="fa-solid fa-arrow-left me-1"></i>Home
                </a>
                <a href="{{ route('home') }}#contact" class="btn btn-sm btn-cyber px-3 rounded-pill">
                    {{ __('messages.nav_contact') }}
                </a>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            <!-- Header -->
            <div class="row align-items-end g-4 mb-5">
                <div class="col-lg-8">
                    <div class="eyebrow mb-3">{{ __('messages.blog_eyebrow') }}</div>
                    <h1 class="display-5 fw-bold mb-2">{{ __('messages.blog_title') }}</h1>
                    <p class="mb-0" style="max-width: 650px;">{{ __('messages.blog_subtitle') }}</p>
                </div>
                <div class="col-lg-4">
                    <form method="GET" action="{{ route('blog.index') }}" class="d-flex gap-2">
                        @if ($activeCategorySlug)
                            <input type="hidden" name="category" value="{{ $activeCategorySlug }}">
                        @endif
                        <input type="search" name="q" value="{{ $search }}" class="form-control bg-dark border-secondary text-white" placeholder="Search articles...">
                        <button type="submit" class="btn btn-cyber px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
            </div>

            <!-- Service-Based Category Filter Pills -->
            <div class="d-flex flex-wrap gap-2 mb-5">
                <a href="{{ route('blog.index', $search ? ['q' => $search] : []) }}"
                   class="filter-pill {{ ! $activeCategorySlug ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>{{ __('messages.filter_all') }}</span>
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('blog.index', array_filter(['category' => $cat->slug, 'q' => $search])) }}"
                       class="filter-pill {{ $activeCategorySlug === $cat->slug ? 'active' : '' }}">
                        <i class="{{ $cat->icon }}"></i>
                        <span>{{ $cat->name }}</span>
                        <span class="badge rounded-pill bg-dark bg-opacity-50 font-mono">{{ $cat->posts_count }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Articles Grid -->
            <div class="row g-4">
                @forelse ($posts as $post)
                    <div class="col-md-6 col-lg-4">
                        <article class="cyber-card h-100 d-flex flex-column">
                            <div class="blog-thumb d-flex align-items-center justify-content-center p-4">
                                @if ($post->cover_image)
                                    <img src="{{ asset('storage/' . ltrim($post->cover_image, '/')) }}" alt="{{ $post->title }}" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                                @else
                                    <div class="text-center position-relative">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2"
                                             style="width: 54px; height: 54px; background: rgba(6, 182, 212, 0.16); border: 1px solid rgba(6, 182, 212, 0.35); color: #06B6D4; font-size: 1.4rem;">
                                            <i class="{{ $post->category->icon ?? 'fa-solid fa-code' }}"></i>
                                        </div>
                                        <div class="font-mono small text-info">{{ $post->category->name ?? 'Engineering' }}</div>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center small font-mono text-secondary mb-2">
                                    <span>{{ optional($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                                    <span><i class="fa-regular fa-clock me-1 text-info"></i>{{ $post->read_time_minutes }} {{ __('messages.blog_min_read') }}</span>
                                </div>

                                <h2 class="h5 fw-bold mb-2">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-white">{{ $post->title }}</a>
                                </h2>
                                <p class="small mb-3 flex-grow-1">{{ $post->excerpt }}</p>

                                @if (is_array($post->tags) && count($post->tags) > 0)
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        @foreach (array_slice($post->tags, 0, 3) as $tag)
                                            <span class="tech-badge">#{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-cyber-outline btn-sm w-100 rounded-3">
                                    {{ __('messages.blog_read_more') }} <i class="fa-solid fa-arrow-right ms-1 text-info"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="cyber-card p-5 text-center">
                            <i class="fa-solid fa-newspaper fs-1 text-info mb-3"></i>
                            <h3 class="h5">No articles found for this filter.</h3>
                            <a href="{{ route('blog.index') }}" class="btn btn-cyber-outline btn-sm mt-2">Reset Filters</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </main>

    <footer class="py-4 border-top border-secondary border-opacity-25 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 small">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="24" style="width: auto;">
                <span class="fw-bold text-white">Salis<span class="text-info">Dev</span></span>
                <span>&copy; {{ date('Y') }} Salistiao Alfaya Cardoso.</span>
            </div>
            <a href="{{ route('home') }}" class="text-info text-decoration-none">salisdev.com</a>
        </div>
    </footer>
</body>
</html>
