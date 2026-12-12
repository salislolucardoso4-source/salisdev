<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Salisdev Executive CMS</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #0B0F19; color: #E5E7EB; transition: background-color 0.2s ease, color 0.2s ease; }
        [data-bs-theme="light"] body { background-color: #F1F5F9; color: #0F172A; }
        .sidebar { width: 260px; min-height: 100vh; background: #111827; border-right: 1px solid rgba(6, 182, 212, 0.22); }
        [data-bs-theme="light"] .sidebar { background: #FFFFFF; border-right-color: #CBD5E1; }
        .sidebar .nav-section { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.1em; color: #64748B; padding: 0.75rem 0.9rem 0.25rem; font-weight: 700; }
        .sidebar .nav-link { color: #9CA3AF; border-radius: 0.5rem; padding: 0.55rem 0.9rem; margin-bottom: 0.15rem; font-size: 0.88rem; }
        [data-bs-theme="light"] .sidebar .nav-link { color: #334155; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(6, 182, 212, 0.15); color: #06B6D4; font-weight: 600; }
        .admin-card { background: #111827; border: 1px solid rgba(6, 182, 212, 0.2); border-radius: 0.85rem; }
        [data-bs-theme="light"] .admin-card { background: #FFFFFF; border-color: #CBD5E1; }
        .admin-topbar { background: #111827; border-bottom: 1px solid rgba(6, 182, 212, 0.2); }
        [data-bs-theme="light"] .admin-topbar { background: #FFFFFF; border-bottom-color: #CBD5E1; }
        .btn-cyber { background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712; font-weight: 600; border: none; }
        .btn-cyber:hover { color: #030712; opacity: 0.92; }
    </style>
    <script>
        (function() {
            const saved = localStorage.getItem('salisdev_admin_theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar p-3 d-none d-lg-flex flex-column flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none fw-bold fs-5 mb-3 px-2">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="34" style="width: auto;">
                <span>Salis<span class="text-info">Dev</span></span>
            </a>

            <nav class="nav flex-column flex-grow-1">
                <div class="nav-section">Executive</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-gauge-high me-2"></i>Overview & Analytics
                </a>

                <div class="nav-section">Content CMS</div>
                <a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
                    <i class="fa-solid fa-images me-2"></i>Hero Sliders
                </a>
                <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                    <i class="fa-solid fa-cubes me-2"></i>Service Pillars
                </a>
                <a class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}" href="{{ route('admin.portfolios.index') }}">
                    <i class="fa-solid fa-layer-group me-2"></i>Portfolios
                </a>
                <a class="nav-link {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}" href="{{ route('admin.blog-categories.index') }}">
                    <i class="fa-solid fa-tags me-2"></i>Blog Categories
                </a>
                <a class="nav-link {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}" href="{{ route('admin.blog-posts.index') }}">
                    <i class="fa-solid fa-newspaper me-2"></i>Blog Posts
                </a>
                <a class="nav-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}" href="{{ route('admin.partners.index') }}">
                    <i class="fa-solid fa-handshake me-2"></i>Partners & Clients
                </a>
                <a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}">
                    <i class="fa-solid fa-star me-2"></i>Testimonials
                </a>
                <a class="nav-link {{ request()->routeIs('admin.cv.*') ? 'active' : '' }}" href="{{ route('admin.cv.index') }}">
                    <i class="fa-solid fa-id-badge me-2"></i>CV / Resume Manager
                </a>

                <div class="nav-section">AI & Client CRM</div>
                <a class="nav-link {{ request()->routeIs('admin.knowledge.*') ? 'active' : '' }}" href="{{ route('admin.knowledge.index') }}">
                    <i class="fa-solid fa-brain me-2"></i>AI Knowledge Base
                </a>
                <a class="nav-link {{ request()->routeIs('admin.chat-logs.*') ? 'active' : '' }}" href="{{ route('admin.chat-logs.index') }}">
                    <i class="fa-solid fa-comments me-2"></i>AI Chat Logs
                </a>
                <a class="nav-link {{ request()->routeIs('admin.leads.*') ? 'active' : '' }}" href="{{ route('admin.leads.index') }}">
                    <i class="fa-solid fa-user-plus me-2"></i>Leads CRM
                </a>
                <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                    <i class="fa-solid fa-envelope me-2"></i>Contact Messages
                </a>

                <div class="nav-section">System & Security</div>
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="fa-solid fa-sliders me-2"></i>Site Settings
                </a>
                <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" href="{{ route('admin.media.index') }}">
                    <i class="fa-solid fa-photo-film me-2"></i>Media Library
                </a>
                <a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}" href="{{ route('admin.audit-logs.index') }}">
                    <i class="fa-solid fa-shield-halved me-2"></i>Security Audit Log
                </a>
            </nav>

            <div class="pt-3 mt-3 border-top border-secondary border-opacity-25">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-info w-100 mb-2">
                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>View Public Site
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center gap-3">
                <h1 class="h5 mb-0 fw-bold">@yield('title', 'Dashboard')</h1>
                <div class="d-flex align-items-center gap-3 small">
                    <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-secondary" title="Toggle Dark/Light Theme">
                        <i class="fa-solid fa-circle-half-stroke me-1"></i>Theme
                    </button>
                    <span class="text-secondary d-none sm:inline"><i class="fa-solid fa-user-shield text-info me-1"></i>{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success border-0 bg-success bg-opacity-25 mb-4">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-25 mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('themeToggleBtn')?.addEventListener('click', function () {
            const html = document.documentElement;
            const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('salisdev_admin_theme', next);
        });
    </script>
    @stack('scripts')
</body>
</html>
