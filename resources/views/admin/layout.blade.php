<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Salisdev Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #0B0F19; color: #E5E7EB; }
        .sidebar { width: 250px; min-height: 100vh; background: #111827; border-right: 1px solid rgba(6, 182, 212, 0.2); }
        .sidebar .nav-link { color: #9CA3AF; border-radius: 0.5rem; padding: 0.65rem 0.9rem; margin-bottom: 0.25rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(6, 182, 212, 0.14); color: #06B6D4; }
        .admin-card { background: #111827; border: 1px solid rgba(6, 182, 212, 0.2); border-radius: 0.85rem; }
        .btn-cyber { background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712; font-weight: 600; border: none; }
        .btn-cyber:hover { color: #030712; opacity: 0.92; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar p-3 d-none d-lg-flex flex-column">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white fw-bold fs-5 mb-4 px-2">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="34" style="width: auto;">
                Salis<span class="text-info">Dev</span>
            </a>

            <nav class="nav flex-column flex-grow-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-gauge-high me-2"></i>Dashboard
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
                <a class="nav-link {{ request()->routeIs('admin.knowledge.*') ? 'active' : '' }}" href="{{ route('admin.knowledge.index') }}">
                    <i class="fa-solid fa-brain me-2"></i>AI Knowledge Base
                </a>
                <a class="nav-link {{ request()->routeIs('admin.leads.*') ? 'active' : '' }}" href="{{ route('admin.leads.index') }}">
                    <i class="fa-solid fa-user-plus me-2"></i>Chat Leads
                </a>
                <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                    <i class="fa-solid fa-envelope me-2"></i>Contact Messages
                </a>
            </nav>

            <div class="pt-3 border-top border-secondary border-opacity-25">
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
        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="px-4 py-3 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center" style="background: #111827;">
                <h1 class="h5 mb-0 fw-bold">@yield('title', 'Dashboard')</h1>
                <div class="d-flex align-items-center gap-3 small text-secondary">
                    <span><i class="fa-solid fa-user-shield text-info me-1"></i>{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white mb-4">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white mb-4">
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
</body>
</html>
