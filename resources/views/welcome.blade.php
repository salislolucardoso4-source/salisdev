@php
    $defaultPortfolios = [
        [
            'id' => 1,
            'title' => 'Prontu Servi (Super App)',
            'slug' => 'prontu-servi-super-app',
            'category' => 'mobile',
            'summary' => 'Android & iOS multi-service ride-hailing, express delivery, and on-demand marketplace engineered for Timor-Leste.',
            'challenge' => 'Urban mobility and local delivery in Dili lacked a unified, low-bandwidth mobile platform capable of real-time GPS driver dispatch, multi-role wallets, and reliable offline recovery.',
            'solution' => 'Architected a Flutter cross-platform mobile client paired with native Android/iOS background location services, WebSocket live driver tracking, and a Laravel REST API backend with Redis-backed dispatch queues.',
            'tech_stack' => ['Flutter', 'Kotlin', 'Swift', 'Laravel API', 'WebSockets', 'Google Maps'],
            'thumbnail' => null,
            'live_url' => 'https://salisdev.com',
            'github_url' => 'https://github.com/salislolucardoso4-source',
            'is_featured' => true,
        ],
        [
            'id' => 2,
            'title' => 'Salisdev AI & Enterprise Knowledge Assistant',
            'slug' => 'salisdev-ai-knowledge-assistant',
            'category' => 'ai',
            'summary' => 'Context-aware Gemini-powered RAG chatbot & workflow automation engine with dynamic database grounding and lead capture.',
            'challenge' => 'Businesses needed an accurate 24/7 multilingual assistant (English, Tetum, Portuguese, Indonesian) that answers strictly from verified company data without hallucinating prices or capabilities.',
            'solution' => 'Built a Laravel 12 + Google Gemini 2.5 Flash orchestration layer with dynamic system-prompt injection from MySQL knowledge bases, rate limiting, CSRF security, and automated lead extraction.',
            'tech_stack' => ['Gemini 2.5 Flash', 'Laravel 12', 'RAG', 'Alpine.js', 'MySQL', 'REST API'],
            'thumbnail' => null,
            'live_url' => 'https://salisdev.com',
            'github_url' => 'https://github.com/salislolucardoso4-source',
            'is_featured' => true,
        ],
        [
            'id' => 3,
            'title' => 'ZKTeco Biometric Attendance & Local Network Dashboard',
            'slug' => 'zkteco-biometric-network-dashboard',
            'category' => 'network_security',
            'summary' => 'Direct hardware-to-web IP integration (192.168.x.x) bridging ZKTeco biometric terminals with real-time HR attendance analytics.',
            'challenge' => 'Organizations struggled with manual USB attendance exports, desynchronized branch clocks, and insecure flat LANs exposing biometric devices to unauthorized access.',
            'solution' => 'Designed a segmented VLAN architecture over MikroTik routers with TCP/UDP socket polling to ZKTeco terminals, automated attendance syncing, shift anomaly alerts, and role-based web dashboards.',
            'tech_stack' => ['ZKTeco SDK', 'MikroTik', 'VLAN', 'PHP / Laravel', 'TCP/IP Sockets', 'MySQL'],
            'thumbnail' => null,
            'live_url' => null,
            'github_url' => 'https://github.com/salislolucardoso4-source',
            'is_featured' => true,
        ],
        [
            'id' => 4,
            'title' => 'Enterprise Network & Web Security Hardening',
            'slug' => 'enterprise-network-web-security-hardening',
            'category' => 'network_security',
            'summary' => 'End-to-end MikroTik & Cisco enterprise routing, firewall segmentation, Linux server hardening, and OWASP penetration testing.',
            'challenge' => 'Mission-critical web portals and corporate LANs faced brute-force attacks, misconfigured firewall rules, weak SSL/TLS ciphers, and single points of ISP failure.',
            'solution' => 'Implemented dual-WAN failover on MikroTik/Cisco, zero-trust VLAN isolation, OWASP Top 10 remediation, ModSecurity WAF + Fail2Ban on Linux/cPanel/aaPanel, and automated off-site encrypted backups.',
            'tech_stack' => ['MikroTik', 'Cisco', 'OWASP', 'Linux Hardening', 'WAF / SSL', 'Docker'],
            'thumbnail' => null,
            'live_url' => null,
            'github_url' => 'https://github.com/salislolucardoso4-source',
            'is_featured' => true,
        ],
        [
            'id' => 5,
            'title' => 'Koperativa & MEDIRU Digital Platforms',
            'slug' => 'koperativa-mediru-digital-platforms',
            'category' => 'web',
            'summary' => 'Full-stack Laravel enterprise platforms powering cooperative finance (koperativa.salisdev.com) and digital commerce (merkadu.salisdev.com).',
            'challenge' => 'Local cooperatives and multi-vendor merchants relied on fragmented spreadsheets, causing reconciliation errors, slow reporting, and limited digital reach.',
            'solution' => 'Engineered modular Laravel applications with double-entry ledger audit trails, role-based access control, automated PDF/Excel financial reporting, and cPanel-optimized high-speed deployment.',
            'tech_stack' => ['Laravel', 'MySQL 8', 'Bootstrap 5', 'Alpine.js', 'cPanel', 'REST API'],
            'thumbnail' => null,
            'live_url' => 'https://koperativa.salisdev.com',
            'github_url' => 'https://github.com/salislolucardoso4-source',
            'is_featured' => true,
        ],
    ];

    $portfolioItems = isset($portfolios) && count($portfolios) > 0
        ? $portfolios->map(fn ($p) => [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'category' => $p->category,
            'summary' => $p->summary,
            'challenge' => $p->challenge,
            'solution' => $p->solution,
            'tech_stack' => is_array($p->tech_stack) ? $p->tech_stack : [],
            'impact_metrics' => is_array($p->impact_metrics) ? $p->impact_metrics : [],
            'thumbnail' => $p->thumbnail ? asset('storage/' . ltrim($p->thumbnail, '/')) : null,
            'architecture_diagram' => $p->architecture_diagram ? asset('storage/' . ltrim($p->architecture_diagram, '/')) : null,
            'gallery' => $p->relationLoaded('images') ? $p->images->map(fn ($img) => [
                'url' => asset('storage/' . ltrim($img->image_path, '/')),
                'caption' => $img->caption,
            ])->values()->all() : [],
            'live_url' => $p->live_url,
            'github_url' => $p->github_url,
            'is_featured' => (bool) $p->is_featured,
        ])->values()->all()
        : $defaultPortfolios;

    $siteSettings = $settings ?? [];
    $showPricing = ($siteSettings['section_show_pricing'] ?? '1') === '1';
    $showPartners = ($siteSettings['section_show_partners'] ?? '1') === '1';
    $showTestimonials = ($siteSettings['section_show_testimonials'] ?? '1') === '1';
    $showBlog = ($siteSettings['section_show_blog'] ?? '1') === '1';
    $systemStatus = $siteSettings['system_status_text'] ?? 'All Systems & APIs Operational';

    $currentLocale = app()->getLocale();
    $locales = [
        'en' => [
            'code' => 'EN',
            'label' => 'English (EN)',
            'flag' => '<svg width="20" height="14" viewBox="0 0 60 40" class="flex-shrink-0" style="border-radius:3px;box-shadow:0 0 0 1px rgba(255,255,255,0.22);" aria-hidden="true"><rect width="60" height="40" fill="#012169"/><path d="M0,0 L60,40 M60,0 L0,40" stroke="#FFF" stroke-width="8"/><path d="M0,0 L60,40 M60,0 L0,40" stroke="#C8102E" stroke-width="4.5"/><path d="M30,0 V40 M0,20 H60" stroke="#FFF" stroke-width="12"/><path d="M30,0 V40 M0,20 H60" stroke="#C8102E" stroke-width="7"/></svg>',
        ],
        'tet' => [
            'code' => 'TET',
            'label' => 'Tetum (TET)',
            'flag' => '<svg width="20" height="14" viewBox="0 0 60 40" class="flex-shrink-0" style="border-radius:3px;box-shadow:0 0 0 1px rgba(255,255,255,0.22);" aria-hidden="true"><rect width="60" height="40" fill="#DC241F"/><polygon points="0,0 30,20 0,40" fill="#FFC726"/><polygon points="0,0 20,20 0,40" fill="#000000"/><polygon points="7.5,14.5 9.1,18.4 13.3,18.7 10.1,21.4 11.1,25.5 7.5,23.3 3.9,25.5 4.9,21.4 1.7,18.7 5.9,18.4" fill="#FFFFFF" transform="rotate(-18 7.5 20)"/></svg>',
        ],
        'pt' => [
            'code' => 'PT',
            'label' => 'Português (PT)',
            'flag' => '<svg width="20" height="14" viewBox="0 0 60 40" class="flex-shrink-0" style="border-radius:3px;box-shadow:0 0 0 1px rgba(255,255,255,0.22);" aria-hidden="true"><rect width="24" height="40" fill="#006600"/><rect x="24" width="36" height="40" fill="#FF0000"/><circle cx="24" cy="20" r="7" fill="#FFCC00" stroke="#B8860B" stroke-width="1"/><rect x="21.5" y="17" width="5" height="6" rx="1" fill="#FFFFFF" stroke="#FF0000" stroke-width="1.2"/></svg>',
        ],
        'id' => [
            'code' => 'ID',
            'label' => 'Bahasa Indonesia (ID)',
            'flag' => '<svg width="20" height="14" viewBox="0 0 60 40" class="flex-shrink-0" style="border-radius:3px;box-shadow:0 0 0 1px rgba(255,255,255,0.22);" aria-hidden="true"><rect width="60" height="20" fill="#CE1126"/><rect y="20" width="60" height="20" fill="#FFFFFF"/></svg>',
        ],
    ];
    $activeLocale = $locales[$currentLocale] ?? $locales['en'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $currentLocale) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Salisdev — Salistiao Alfaya Cardoso | Mobile, AI & Network Security Engineer</title>
    <meta name="description" content="Salisdev (salisdev.com) — Portfolio of Salistiao Alfaya Cardoso, Android & iOS Developer, AI Engineer, and Network & Security Specialist in Dili, Timor-Leste.">
    <meta name="keywords" content="Salisdev, Salistiao Alfaya Cardoso, Timor-Leste Developer, Android iOS Developer, AI Engineer, Gemini API, MikroTik Cisco, Cybersecurity, Laravel">
    <meta property="og:title" content="Salisdev — Architecting Intelligent Mobile Apps, AI Automation & Resilient Networks">
    <meta property="og:description" content="Personal portfolio & AI Assistant of Salistiao Alfaya Cardoso in Dili, Timor-Leste.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://salisdev.com">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 + FontAwesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>

    <style>
        :root {
            --bg-primary: #0B0F19;
            --bg-surface: #111827;
            --bg-surface-elevated: rgba(17, 24, 39, 0.85);
            --border-cyber: rgba(6, 182, 212, 0.22);
            --border-cyber-strong: rgba(6, 182, 212, 0.55);
            --accent-cyan: #06B6D4;
            --accent-blue: #3B82F6;
            --text-heading: #F9FAFB;
            --text-body: #9CA3AF;
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--bg-primary);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-body);
            overflow-x: hidden;
            line-height: 1.65;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Glassmorphism & Cyber Cards */
        .cyber-nav {
            background: rgba(11, 15, 25, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-cyber);
        }

        .cyber-card {
            background: linear-gradient(145deg, rgba(17, 24, 39, 0.92), rgba(11, 15, 25, 0.95));
            border: 1px solid var(--border-cyber);
            border-radius: 1rem;
            transition: transform 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease;
        }

        .cyber-card:hover {
            transform: translateY(-5px);
            border-color: var(--border-cyber-strong);
            box-shadow: 0 18px 40px -15px rgba(6, 182, 212, 0.22);
        }

        .text-gradient {
            background: linear-gradient(90deg, #06B6D4 0%, #3B82F6 60%, #60A5FA 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-cyber {
            background: linear-gradient(135deg, #06B6D4, #3B82F6);
            color: #030712;
            font-weight: 600;
            border: none;
            box-shadow: 0 0 22px rgba(6, 182, 212, 0.35);
            transition: all 0.25s ease;
        }

        .btn-cyber:hover {
            color: #030712;
            transform: translateY(-1px);
            box-shadow: 0 0 32px rgba(6, 182, 212, 0.6);
        }

        .btn-cyber-outline {
            background: rgba(6, 182, 212, 0.08);
            color: #E0F2FE;
            border: 1px solid var(--border-cyber-strong);
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .btn-cyber-outline:hover {
            background: rgba(6, 182, 212, 0.18);
            color: #FFFFFF;
            border-color: var(--accent-cyan);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent-cyan);
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.28);
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            min-height: 92vh;
            display: flex;
            align-items: center;
            padding-top: 6.5rem;
            padding-bottom: 4.5rem;
            overflow: hidden;
        }

        #network-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            opacity: 0.55;
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.16) 0%, rgba(59, 130, 246, 0.06) 45%, transparent 70%);
            top: -120px;
            right: -100px;
            z-index: 0;
            pointer-events: none;
        }

        .terminal-window {
            background: rgba(11, 15, 25, 0.92);
            border: 1px solid rgba(6, 182, 212, 0.35);
            border-radius: 0.9rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55), 0 0 35px rgba(6, 182, 212, 0.12);
            overflow: hidden;
        }

        .terminal-bar {
            background: rgba(17, 24, 39, 0.95);
            border-bottom: 1px solid rgba(6, 182, 212, 0.18);
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .terminal-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .expertise-icon {
            width: 52px;
            height: 52px;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.18), rgba(59, 130, 246, 0.18));
            border: 1px solid rgba(6, 182, 212, 0.3);
            color: var(--accent-cyan);
            font-size: 1.35rem;
        }

        /* Portfolio Filter Pills */
        .filter-pill {
            background: rgba(17, 24, 39, 0.85);
            color: var(--text-body);
            border: 1px solid var(--border-cyber);
            border-radius: 999px;
            padding: 0.48rem 1.15rem;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.22s ease;
        }

        .filter-pill:hover {
            color: #F9FAFB;
            border-color: var(--accent-cyan);
        }

        .filter-pill.active {
            background: linear-gradient(135deg, #06B6D4, #3B82F6);
            color: #030712;
            border-color: transparent;
            font-weight: 600;
            box-shadow: 0 0 18px rgba(6, 182, 212, 0.35);
        }

        .portfolio-thumb {
            height: 195px;
            border-bottom: 1px solid var(--border-cyber);
            border-radius: 1rem 1rem 0 0;
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at top right, rgba(6, 182, 212, 0.22), rgba(11, 15, 25, 0.96) 72%);
        }

        .tech-badge {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem;
            color: #BAE6FD;
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.24);
            padding: 0.24rem 0.6rem;
            border-radius: 0.4rem;
        }

        .form-control-cyber {
            background-color: rgba(11, 15, 25, 0.9);
            border: 1px solid var(--border-cyber);
            color: #F9FAFB;
            border-radius: 0.65rem;
            padding: 0.75rem 1rem;
        }

        .form-control-cyber:focus {
            background-color: rgba(11, 15, 25, 1);
            border-color: var(--accent-cyan);
            color: #F9FAFB;
            box-shadow: 0 0 0 0.2rem rgba(6, 182, 212, 0.18);
        }

        .form-control-cyber::placeholder {
            color: #6B7280;
        }

        /* Case Study Modal */
        .cyber-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1060;
            background: rgba(3, 7, 18, 0.82);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .cyber-modal {
            background: #111827;
            border: 1px solid var(--border-cyber-strong);
            border-radius: 1.15rem;
            max-width: 780px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.7), 0 0 40px rgba(6, 182, 212, 0.18);
        }

        /* Floating AI Chat Widget */
        .ai-fab {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 1050;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            background: linear-gradient(135deg, #06B6D4, #3B82F6);
            color: #030712;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.45);
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .ai-fab:hover {
            transform: scale(1.07);
            box-shadow: 0 12px 38px rgba(6, 182, 212, 0.65);
        }

        .ai-chat-panel {
            position: fixed;
            bottom: 5.8rem;
            right: 1.5rem;
            z-index: 1050;
            width: min(410px, calc(100vw - 2rem));
            height: min(600px, calc(100vh - 8rem));
            background: rgba(17, 24, 39, 0.96);
            backdrop-filter: blur(18px);
            border: 1px solid var(--border-cyber-strong);
            border-radius: 1.2rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.72), 0 0 30px rgba(6, 182, 212, 0.18);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .ai-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }

        .ai-bubble-bot {
            background: rgba(11, 15, 25, 0.92);
            border: 1px solid rgba(6, 182, 212, 0.24);
            color: #E5E7EB;
            border-radius: 1rem 1rem 1rem 0.25rem;
            padding: 0.75rem 0.95rem;
            max-width: 88%;
            font-size: 0.9rem;
        }

        .ai-bubble-user {
            background: linear-gradient(135deg, #06B6D4, #3B82F6);
            color: #030712;
            font-weight: 500;
            border-radius: 1rem 1rem 0.25rem 1rem;
            padding: 0.75rem 0.95rem;
            max-width: 85%;
            align-self: flex-end;
            font-size: 0.9rem;
        }

        .ai-chip {
            font-size: 0.76rem;
            color: #BAE6FD;
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.28);
            border-radius: 999px;
            padding: 0.28rem 0.7rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .ai-chip:hover {
            background: rgba(6, 182, 212, 0.25);
            color: #FFFFFF;
        }

        .typing-dots span {
            display: inline-block;
            width: 6px;
            height: 6px;
            margin: 0 2px;
            background: var(--accent-cyan);
            border-radius: 50%;
            animation: bounceDot 1.3s infinite ease-in-out both;
        }

        .typing-dots span:nth-child(1) { animation-delay: -0.32s; }
        .typing-dots span:nth-child(2) { animation-delay: -0.16s; }

        @keyframes bounceDot {
            0%, 80%, 100% { transform: scale(0.4); opacity: 0.4; }
            40% { transform: scale(1); opacity: 1; }
        }

        .section-padding {
            padding: 5.5rem 0;
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(6, 182, 212, 0.3), transparent);
        }
    </style>
</head>
<body x-data="salisdevApp()" @open-ai-chat.window="openChat($event.detail?.prompt)">

    <!-- Sticky Glassmorphic Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top cyber-nav py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#top">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="40" style="width: auto; filter: drop-shadow(0 0 8px rgba(6, 182, 212, 0.35));">
                <span class="fs-5 tracking-tight">Salis<span style="color: var(--accent-cyan);">Dev</span></span>
            </a>

            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item"><a class="nav-link px-3" href="#expertise">{{ __('messages.nav_expertise') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#portfolio">{{ __('messages.nav_portfolio') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#tech-stack">{{ __('messages.nav_tech_stack') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('blog.index') }}">{{ __('messages.nav_blog') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#contact">{{ __('messages.nav_contact') }}</a></li>
                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <!-- Quad-lingual Switcher with Crisp SVG Flags -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-cyber-outline dropdown-toggle font-mono d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {!! $activeLocale['flag'] !!}
                            <span>{{ $activeLocale['code'] }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary">
                            @foreach ($locales as $locKey => $locItem)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ $currentLocale === $locKey ? 'active' : '' }}" href="{{ url('/lang/' . $locKey) }}">
                                        {!! $locItem['flag'] !!}
                                        <span>{{ $locItem['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ url('/admin') }}" class="btn btn-sm btn-outline-secondary" title="Admin CMS">
                        <i class="fa-solid fa-shield-halved"></i>
                    </a>

                    <button type="button" class="btn btn-sm btn-cyber px-3 py-2 rounded-pill" @click="openChat()">
                        <i class="fa-solid fa-sparkles me-1"></i> {{ __('messages.nav_ask_ai') }}
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="top" class="hero-section">
        <canvas id="network-canvas" aria-hidden="true"></canvas>
        <div class="hero-glow" aria-hidden="true"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="eyebrow mb-4">
                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: #06B6D4; box-shadow: 0 0 10px #06B6D4;"></span>
                        {{ __('messages.hero_badge') }}
                    </div>

                    <h1 class="display-4 fw-bold mb-4 lh-sm">
                        {{ __('messages.hero_title_1') }}
                        <span class="text-gradient">{{ __('messages.hero_title_highlight') }}</span>
                        {{ __('messages.hero_title_2') }}
                    </h1>

                    <p class="lead mb-4" style="color: #CBD5E1; max-width: 620px;">
                        {{ __('messages.hero_subtitle') }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-5">
                        <a href="#portfolio" class="btn btn-cyber btn-lg px-4 py-3 rounded-3">
                            <i class="fa-solid fa-layer-group me-2"></i>{{ __('messages.hero_cta_portfolio') }}
                        </a>
                        <button type="button" class="btn btn-cyber-outline btn-lg px-4 py-3 rounded-3" @click="openChat()">
                            <i class="fa-solid fa-robot me-2 text-info"></i>{{ __('messages.hero_cta_ai') }}
                        </button>
                    </div>

                    <div class="row g-3 pt-2 border-top border-secondary border-opacity-25">
                        <div class="col-4">
                            <div class="fs-4 fw-bold text-white font-mono">Android & iOS</div>
                            <div class="small text-secondary">Flutter • Kotlin • Swift</div>
                        </div>
                        <div class="col-4">
                            <div class="fs-4 fw-bold text-white font-mono">Gemini AI</div>
                            <div class="small text-secondary">RAG • Automation</div>
                        </div>
                        <div class="col-4">
                            <div class="fs-4 fw-bold text-white font-mono">NetSec</div>
                            <div class="small text-secondary">MikroTik • OWASP</div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Terminal Architecture Card -->
                <div class="col-lg-5">
                    <div class="terminal-window">
                        <div class="terminal-bar">
                            <span class="terminal-dot bg-danger"></span>
                            <span class="terminal-dot bg-warning"></span>
                            <span class="terminal-dot bg-success"></span>
                            <span class="ms-2 small font-mono text-secondary">salisdev@dili-tl: ~/architecture</span>
                        </div>
                        <div class="p-4 font-mono small" style="line-height: 1.8;">
                            <div class="text-info">$ whoami</div>
                            <div class="text-light mb-2">Salistiao Alfaya Cardoso — Lead Systems Architect</div>

                            <div class="text-info">$ cat /etc/salisdev/capabilities.json</div>
                            <pre class="text-secondary mb-3 p-3 rounded-3" style="background: rgba(17, 24, 39, 0.9); border: 1px solid rgba(6, 182, 212, 0.16); overflow-x: auto;">{
  "mobile": ["Flutter", "Kotlin", "Swift"],
  "ai": ["Gemini 2.5 Flash", "RAG", "Agents"],
  "network": ["MikroTik", "Cisco", "ZKTeco"],
  "security": ["OWASP", "Linux", "WAF/SSL"],
  "location": "Dili, Timor-Leste"
}</pre>

                            <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary border-opacity-25">
                                <span class="text-success"><i class="fa-solid fa-circle-check me-1"></i> AI Assistant Ready</span>
                                <button type="button" class="btn btn-sm btn-cyber-outline font-mono" @click="openChat('Tell me about Salistiao and his top projects')">
                                    run ./ask-ai
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="section-divider"></div>

    <!-- Core Expertise (4-Column Grid) -->
    <section id="expertise" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <div class="eyebrow mb-3">{{ __('messages.expertise_eyebrow') }}</div>
                <h2 class="display-6 fw-bold mb-3">{{ __('messages.expertise_title') }}</h2>
                <p class="mx-auto" style="max-width: 640px;">{{ __('messages.expertise_subtitle') }}</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="expertise-icon mb-4"><i class="fa-solid fa-mobile-screen-button"></i></div>
                        <h3 class="h5 fw-bold mb-3">{{ __('messages.exp_mobile_title') }}</h3>
                        <p class="small mb-3">{{ __('messages.exp_mobile_desc') }}</p>
                        <div class="d-flex flex-wrap gap-1 mt-auto">
                            <span class="tech-badge">Flutter</span>
                            <span class="tech-badge">Kotlin</span>
                            <span class="tech-badge">Swift</span>
                            <span class="tech-badge">REST API</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="expertise-icon mb-4"><i class="fa-solid fa-brain"></i></div>
                        <h3 class="h5 fw-bold mb-3">{{ __('messages.exp_ai_title') }}</h3>
                        <p class="small mb-3">{{ __('messages.exp_ai_desc') }}</p>
                        <div class="d-flex flex-wrap gap-1 mt-auto">
                            <span class="tech-badge">Gemini API</span>
                            <span class="tech-badge">RAG</span>
                            <span class="tech-badge">Automation</span>
                            <span class="tech-badge">Python</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="expertise-icon mb-4"><i class="fa-solid fa-network-wired"></i></div>
                        <h3 class="h5 fw-bold mb-3">{{ __('messages.exp_net_title') }}</h3>
                        <p class="small mb-3">{{ __('messages.exp_net_desc') }}</p>
                        <div class="d-flex flex-wrap gap-1 mt-auto">
                            <span class="tech-badge">MikroTik</span>
                            <span class="tech-badge">Cisco</span>
                            <span class="tech-badge">VLANs</span>
                            <span class="tech-badge">ZKTeco IoT</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="expertise-icon mb-4"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3 class="h5 fw-bold mb-3">{{ __('messages.exp_sec_title') }}</h3>
                        <p class="small mb-3">{{ __('messages.exp_sec_desc') }}</p>
                        <div class="d-flex flex-wrap gap-1 mt-auto">
                            <span class="tech-badge">OWASP</span>
                            <span class="tech-badge">Linux</span>
                            <span class="tech-badge">Docker</span>
                            <span class="tech-badge">SSL / WAF</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- Interactive Portfolio Showcase -->
    <section id="portfolio" class="section-padding">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4 mb-5">
                <div>
                    <div class="eyebrow mb-3">{{ __('messages.portfolio_eyebrow') }}</div>
                    <h2 class="display-6 fw-bold mb-2">{{ __('messages.portfolio_title') }}</h2>
                    <p class="mb-0" style="max-width: 620px;">{{ __('messages.portfolio_subtitle') }}</p>
                </div>

                <!-- Dynamic Category Filter Tabs (Alpine.js) -->
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="filter-pill" :class="{ active: activeCategory === 'all' }" @click="activeCategory = 'all'">
                        {{ __('messages.filter_all') }}
                    </button>
                    <button type="button" class="filter-pill" :class="{ active: activeCategory === 'mobile' }" @click="activeCategory = 'mobile'">
                        {{ __('messages.filter_mobile') }}
                    </button>
                    <button type="button" class="filter-pill" :class="{ active: activeCategory === 'ai' }" @click="activeCategory = 'ai'">
                        {{ __('messages.filter_ai') }}
                    </button>
                    <button type="button" class="filter-pill" :class="{ active: activeCategory === 'network_security' }" @click="activeCategory = 'network_security'">
                        {{ __('messages.filter_network') }}
                    </button>
                    <button type="button" class="filter-pill" :class="{ active: activeCategory === 'web' }" @click="activeCategory = 'web'">
                        {{ __('messages.filter_web') }}
                    </button>
                </div>
            </div>

            <div class="row g-4">
                <template x-for="project in filteredPortfolios" :key="project.id">
                    <div class="col-md-6 col-lg-4">
                        <article class="cyber-card h-100 d-flex flex-column">
                            <!-- Thumbnail / Cyber Architecture Preview -->
                            <div class="portfolio-thumb d-flex align-items-center justify-content-center p-4">
                                <template x-if="project.thumbnail">
                                    <img :src="project.thumbnail" :alt="project.title" class="w-100 h-100 object-fit-cover position-absolute inset-0">
                                </template>
                                <template x-if="!project.thumbnail">
                                    <div class="text-center position-relative" style="z-index: 1;">
                                        <div class="expertise-icon mx-auto mb-2" style="width: 58px; height: 58px; font-size: 1.55rem;">
                                            <i class="fa-solid" :class="categoryIcon(project.category)"></i>
                                        </div>
                                        <div class="font-mono small text-info text-uppercase" x-text="categoryLabel(project.category)"></div>
                                    </div>
                                </template>
                                <span class="position-absolute top-0 end-0 m-3 badge rounded-pill font-mono"
                                      style="background: rgba(11, 15, 25, 0.85); border: 1px solid rgba(6, 182, 212, 0.35); color: #06B6D4;"
                                      x-text="categoryLabel(project.category)"></span>
                            </div>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h3 class="h5 fw-bold mb-2" x-text="project.title"></h3>
                                <p class="small mb-3 flex-grow-1" x-text="project.summary"></p>

                                <div class="d-flex flex-wrap gap-1 mb-4">
                                    <template x-for="tech in project.tech_stack.slice(0, 4)" :key="tech">
                                        <span class="tech-badge" x-text="tech"></span>
                                    </template>
                                </div>

                                <button type="button" class="btn btn-cyber-outline w-100 rounded-3" @click="openCaseStudy(project)">
                                    <i class="fa-solid fa-up-right-from-square me-2 text-info"></i>{{ __('messages.view_case_study') }}
                                </button>
                            </div>
                        </article>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- Tech Stack & Credentials Matrix -->
    <section id="tech-stack" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <div class="eyebrow mb-3">{{ __('messages.stack_eyebrow') }}</div>
                <h2 class="display-6 fw-bold mb-3">{{ __('messages.stack_title') }}</h2>
                <p class="mx-auto" style="max-width: 620px;">{{ __('messages.stack_subtitle') }}</p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="font-mono small text-info mb-3"><i class="fa-solid fa-mobile me-2"></i>MOBILE</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="tech-badge">Flutter</span>
                            <span class="tech-badge">Dart</span>
                            <span class="tech-badge">Kotlin</span>
                            <span class="tech-badge">Swift</span>
                            <span class="tech-badge">Firebase</span>
                            <span class="tech-badge">REST / GraphQL</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="font-mono small text-info mb-3"><i class="fa-solid fa-microchip me-2"></i>AI & BACKEND</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="tech-badge">Laravel 12</span>
                            <span class="tech-badge">PHP 8.3/8.4</span>
                            <span class="tech-badge">Gemini 2.5 API</span>
                            <span class="tech-badge">RAG Pipelines</span>
                            <span class="tech-badge">Python</span>
                            <span class="tech-badge">MySQL 8 / MariaDB</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="font-mono small text-info mb-3"><i class="fa-solid fa-lock me-2"></i>NETWORK & SECURITY</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="tech-badge">MikroTik RouterOS</span>
                            <span class="tech-badge">Cisco IOS</span>
                            <span class="tech-badge">VLAN / BGP / OSPF</span>
                            <span class="tech-badge">ZKTeco Biometrics</span>
                            <span class="tech-badge">OWASP Top 10</span>
                            <span class="tech-badge">WAF & SSL/TLS</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cyber-card h-100 p-4">
                        <div class="font-mono small text-info mb-3"><i class="fa-solid fa-cloud me-2"></i>CLOUD & DEVOPS</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="tech-badge">Linux (Ubuntu/Debian)</span>
                            <span class="tech-badge">Docker</span>
                            <span class="tech-badge">cPanel / aaPanel</span>
                            <span class="tech-badge">Nginx / Apache</span>
                            <span class="tech-badge">GitHub Actions</span>
                            <span class="tech-badge">Cloudflare</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Direct Credentials Strip -->
            <div class="cyber-card p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h4 class="h5 fw-bold mb-1">Salistiao Alfaya Cardoso — Salisdev</h4>
                    <p class="small mb-0">Dili, Timor-Leste • GitHub: <span class="font-mono text-info">salislolucardoso4-source</span> • Direct WhatsApp: <span class="font-mono text-info">+670 7874 3386</span></p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('cv') }}" class="btn btn-cyber">
                        <i class="fa-solid fa-file-pdf me-2"></i>Download CV / Profile
                    </a>
                    <a href="{{ $siteSettings['github_url'] ?? 'https://github.com/salislolucardoso4-source' }}" target="_blank" rel="noopener noreferrer" class="btn btn-cyber-outline">
                        <i class="fa-brands fa-github me-2"></i>GitHub Profile
                    </a>
                    <a href="https://wa.me/{{ $siteSettings['whatsapp_number'] ?? '67078743386' }}?text=Hello%20Salistiao%2C%20I%20visited%20salisdev.com%20and%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" class="btn btn-success">
                        <i class="fa-brands fa-whatsapp me-2"></i>+670 7874 3386
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($showPricing)
    <div class="section-divider"></div>

    <!-- Live Service & Engagement Models -->
    <section id="engagement" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <div class="eyebrow mb-3">Engagement Models</div>
                <h2 class="display-6 fw-bold mb-3">Flexible Services & Advisory Tiers</h2>
                <p class="mx-auto" style="max-width: 640px;">Transparent engineering engagement models tailored for startups, cooperatives, and government/enterprise institutions.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="cyber-card h-100 p-4 d-flex flex-column">
                        <div class="font-mono small text-info mb-2">01 / TURNKEY DELIVERY</div>
                        <h3 class="h4 fw-bold mb-2">Project-Based Development</h3>
                        <p class="small mb-4">End-to-end architecture and delivery for Android & iOS apps, Laravel platforms, and custom Gemini AI assistants.</p>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-4 flex-grow-1">
                            <li><i class="fa-solid fa-check text-info me-2"></i>System Architecture & UI/UX Blueprint</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>Mobile (Flutter/Kotlin/Swift) & Web API</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>cPanel / Cloud Deployment & Handover</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>30-Day Post-Launch Stability Support</li>
                        </ul>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-cyber" @click="requestProposal('Project-Based Development')">
                                <i class="fa-solid fa-file-signature me-2"></i>Request Proposal
                            </button>
                            <button type="button" class="btn btn-cyber-outline btn-sm" @click="openChat('I want to consult about Project-Based Development for a mobile/web/AI project.')">
                                <i class="fa-solid fa-robot me-1 text-info"></i>Consult via AI
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cyber-card h-100 p-4 d-flex flex-column" style="border-color: rgba(6, 182, 212, 0.55); box-shadow: 0 0 30px rgba(6, 182, 212, 0.14);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-mono small text-info">02 / INFRASTRUCTURE & SEC</span>
                            <span class="badge bg-info text-dark font-mono">POPULAR</span>
                        </div>
                        <h3 class="h4 fw-bold mb-2">Enterprise Network & Security Audit</h3>
                        <p class="small mb-4">Comprehensive MikroTik/Cisco architecture overhaul, ZKTeco IoT isolation, and OWASP Top 10 web penetration testing.</p>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-4 flex-grow-1">
                            <li><i class="fa-solid fa-check text-info me-2"></i>MikroTik / Cisco VLAN & Dual-WAN Failover</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>OWASP Vulnerability & Penetration Report</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>Linux / cPanel / aaPanel & WAF Hardening</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>ZKTeco Biometric LAN-to-Web Integration</li>
                        </ul>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-cyber" @click="requestProposal('Enterprise Network & Security Audit')">
                                <i class="fa-solid fa-shield-halved me-2"></i>Request Security Audit
                            </button>
                            <button type="button" class="btn btn-cyber-outline btn-sm" @click="openChat('Tell me about your Enterprise Network & Security Audit service.')">
                                <i class="fa-solid fa-robot me-1 text-info"></i>Consult via AI
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cyber-card h-100 p-4 d-flex flex-column">
                        <div class="font-mono small text-info mb-2">03 / ONGOING PARTNER</div>
                        <h3 class="h4 fw-bold mb-2">Dedicated Technical Retainer</h3>
                        <p class="small mb-4">Priority fractional CTO, DevSecOps monitoring, AI workflow optimization, and on-call engineering advisory.</p>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-4 flex-grow-1">
                            <li><i class="fa-solid fa-check text-info me-2"></i>Priority WhatsApp & Remote SLA Support</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>Monthly Server Patching & Backup Audits</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>Continuous Feature & AI Prompt Tuning</li>
                            <li><i class="fa-solid fa-check text-info me-2"></i>Executive Architecture Reviews</li>
                        </ul>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-cyber" @click="requestProposal('Dedicated Technical Retainer / Advisory')">
                                <i class="fa-solid fa-handshake me-2"></i>Request Retainer
                            </button>
                            <button type="button" class="btn btn-cyber-outline btn-sm" @click="openChat('How does your Dedicated Technical Retainer / Advisory work?')">
                                <i class="fa-solid fa-robot me-1 text-info"></i>Consult via AI
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if ($showPartners && isset($partners) && $partners->isNotEmpty())
    <div class="section-divider"></div>

    <!-- Clients, Institutions & Strategic Partners -->
    <section id="partners" class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <div class="font-mono small text-info text-uppercase tracking-wider">Trusted Collaborations & Strategic Partners</div>
            </div>
            <div class="row g-3 justify-content-center align-items-center">
                @foreach ($partners as $partner)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ $partner->website_url ?: '#contact' }}" target="{{ $partner->website_url ? '_blank' : '_self' }}" rel="noopener noreferrer"
                           class="cyber-card p-3 text-center d-block text-decoration-none h-100"
                           style="opacity: 0.82; transition: all 0.25s ease;"
                           onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.82'">
                            @if ($partner->logo_path)
                                <img src="{{ asset('storage/' . ltrim($partner->logo_path, '/')) }}" alt="{{ $partner->name }}" loading="lazy" style="max-height: 36px; width: auto;" class="mb-2">
                            @else
                                <div class="fw-bold text-white small">{{ $partner->name }}</div>
                            @endif
                            @if ($partner->category)
                                <div class="font-mono text-secondary" style="font-size: 0.66rem;">{{ $partner->category }}</div>
                            @endif
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if ($showTestimonials && isset($testimonials) && $testimonials->isNotEmpty())
    <div class="section-divider"></div>

    <!-- Verified Testimonials & Endorsements -->
    <section id="testimonials" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <div class="eyebrow mb-3">Verified Endorsements</div>
                <h2 class="display-6 fw-bold mb-3">What Partners & Clients Say</h2>
            </div>
            <div class="row g-4">
                @foreach ($testimonials as $t)
                    <div class="col-md-6 col-lg-4">
                        <div class="cyber-card h-100 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="text-warning small">
                                    @for ($i = 0; $i < $t->rating; $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                @if ($t->project_tag)
                                    <span class="tech-badge">{{ $t->project_tag }}</span>
                                @endif
                            </div>
                            <p class="small text-light fst-italic flex-grow-1 mb-4">"{{ $t->quote }}"</p>
                            <div class="pt-3 border-top border-secondary border-opacity-25">
                                <div class="fw-bold text-white small">{{ $t->client_name }}</div>
                                <div class="small text-info">{{ $t->role }} • {{ $t->organization }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <div class="section-divider"></div>

    <!-- Latest Blog & Technical Insights -->
    @if ($showBlog && isset($latestPosts) && $latestPosts->isNotEmpty())
    <section id="blog" class="section-padding">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
                <div>
                    <div class="eyebrow mb-3">{{ __('messages.blog_eyebrow') }}</div>
                    <h2 class="display-6 fw-bold mb-2">{{ __('messages.blog_title') }}</h2>
                    <p class="mb-0" style="max-width: 620px;">{{ __('messages.blog_subtitle') }}</p>
                </div>
                <a href="{{ route('blog.index') }}" class="btn btn-cyber-outline rounded-pill px-4">
                    {{ __('messages.blog_all_articles') }} <i class="fa-solid fa-arrow-right ms-2 text-info"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach ($latestPosts as $post)
                    <div class="col-md-6 col-lg-4">
                        <article class="cyber-card h-100 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="tech-badge text-decoration-none">
                                    <i class="{{ $post->category->icon ?? 'fa-solid fa-code' }} me-1"></i>{{ $post->category->name }}
                                </a>
                                <span class="small font-mono text-secondary">{{ $post->read_time_minutes }} {{ __('messages.blog_min_read') }}</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-white">{{ $post->title }}</a>
                            </h3>
                            <p class="small mb-4 flex-grow-1">{{ $post->excerpt }}</p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="small font-mono text-info text-decoration-none fw-semibold">
                                {{ __('messages.blog_read_more') }} <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="section-divider"></div>
    @endif

    <!-- Direct Contact Section -->
    <section id="contact" class="section-padding">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <div class="eyebrow mb-3">{{ __('messages.contact_eyebrow') }}</div>
                    <h2 class="display-6 fw-bold mb-3">{{ __('messages.contact_title') }}</h2>
                    <p class="mb-4">{{ __('messages.contact_subtitle') }}</p>

                    <div class="d-flex flex-column gap-3">
                        <div class="cyber-card p-3 d-flex align-items-center gap-3">
                            <div class="expertise-icon" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <div class="small text-secondary">Base Operations</div>
                                <div class="fw-semibold text-white">Dili, Timor-Leste (Remote & On-Site)</div>
                            </div>
                        </div>

                        <div class="cyber-card p-3 d-flex align-items-center gap-3">
                            <div class="expertise-icon" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fa-brands fa-whatsapp"></i></div>
                            <div>
                                <div class="small text-secondary">Direct WhatsApp</div>
                                <a href="https://wa.me/67078743386" target="_blank" rel="noopener noreferrer" class="fw-semibold text-info text-decoration-none font-mono">+670 7874 3386</a>
                            </div>
                        </div>

                        <div class="cyber-card p-3 d-flex align-items-center gap-3">
                            <div class="expertise-icon" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fa-solid fa-globe"></i></div>
                            <div>
                                <div class="small text-secondary">Official Portal</div>
                                <div class="fw-semibold text-white font-mono">https://salisdev.com</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="cyber-card p-4 p-md-5">
                        @if (session('contact_success'))
                            <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white mb-4">
                                <i class="fa-solid fa-circle-check me-2"></i>{{ session('contact_success') }}
                            </div>
                        @endif

                        <template x-if="contactSuccess">
                            <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white mb-4">
                                <i class="fa-solid fa-circle-check me-2"></i><span x-text="contactSuccess"></span>
                            </div>
                        </template>

                        <template x-if="contactError">
                            <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white mb-4">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i><span x-text="contactError"></span>
                            </div>
                        </template>

                        <form method="POST" action="{{ url('/contact') }}" @submit.prevent="submitContact">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-light">{{ __('messages.contact_name') }}</label>
                                    <input type="text" name="name" x-model="contactForm.name" required class="form-control form-control-cyber" placeholder="e.g. Joao da Silva">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-light">{{ __('messages.contact_email') }}</label>
                                    <input type="email" name="email" x-model="contactForm.email" required class="form-control form-control-cyber" placeholder="you@company.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small text-light">{{ __('messages.contact_subject') }}</label>
                                    <input type="text" name="subject" x-model="contactForm.subject" required class="form-control form-control-cyber" placeholder="Mobile App / Gemini AI / Network Audit">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small text-light">{{ __('messages.contact_message') }}</label>
                                    <textarea name="message" rows="4" x-model="contactForm.message" required class="form-control form-control-cyber" placeholder="Describe your goals, timeline, and technical requirements..."></textarea>
                                </div>
                                <div class="col-12 d-flex flex-wrap gap-3 pt-2">
                                    <button type="submit" class="btn btn-cyber px-4 py-2 rounded-3" :disabled="contactSubmitting">
                                        <span x-show="!contactSubmitting"><i class="fa-solid fa-paper-plane me-2"></i>{{ __('messages.contact_send') }}</span>
                                        <span x-show="contactSubmitting"><i class="fa-solid fa-spinner fa-spin me-2"></i>Sending...</span>
                                    </button>

                                    <a :href="whatsappComposeUrl()" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success px-4 py-2 rounded-3">
                                        <i class="fa-brands fa-whatsapp me-2"></i>{{ __('messages.contact_whatsapp') }}
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer with Security & Trust Indicators -->
    <footer class="py-4 border-top border-secondary border-opacity-25">
        <div class="container d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3 small">
            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev Logo" height="26" style="width: auto;">
                <span class="fw-bold text-white">Salis<span class="text-info">Dev</span></span>
                <span class="ms-1">&copy; {{ date('Y') }} Salistiao Alfaya Cardoso. {{ __('messages.footer_rights') }}</span>
            </div>

            <!-- Live System Status Indicator -->
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill font-mono"
                 style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.35); color: #34D399; font-size: 0.74rem;">
                <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: #10B981; box-shadow: 0 0 8px #10B981;"></span>
                {{ $systemStatus }}
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap justify-content-center">
                <a href="{{ route('cv') }}" class="text-secondary text-decoration-none"><i class="fa-solid fa-file-pdf me-1"></i>CV</a>
                <a href="javascript:void(0)" @click="showSecurityModal = true" class="text-secondary text-decoration-none"><i class="fa-solid fa-shield-halved me-1"></i>Security</a>
                <a href="{{ $siteSettings['github_url'] ?? 'https://github.com/salislolucardoso4-source' }}" target="_blank" rel="noopener noreferrer" class="text-secondary text-decoration-none"><i class="fa-brands fa-github me-1"></i>GitHub</a>
                <a href="https://wa.me/{{ $siteSettings['whatsapp_number'] ?? '67078743386' }}" target="_blank" rel="noopener noreferrer" class="text-secondary text-decoration-none"><i class="fa-brands fa-whatsapp me-1"></i>WhatsApp</a>
                <a href="{{ url('/admin') }}" class="text-secondary text-decoration-none"><i class="fa-solid fa-lock me-1"></i>Admin</a>
            </div>
        </div>
    </footer>

    <!-- Privacy-First Notice Banner -->
    <div x-show="showPrivacyNotice" x-cloak class="position-fixed bottom-0 start-0 m-3 p-3 rounded-3 shadow-lg"
         style="z-index: 1040; max-width: 360px; background: rgba(17, 24, 39, 0.96); border: 1px solid rgba(6, 182, 212, 0.35);">
        <div class="d-flex align-items-start gap-2 small">
            <i class="fa-solid fa-user-shield text-info mt-1"></i>
            <div>
                <div class="fw-semibold text-white mb-1">Privacy-First Experience</div>
                <p class="mb-2 text-secondary" style="font-size: 0.78rem;">This site uses essential session cookies for language selection and CSRF security only—no third-party ad trackers.</p>
                <button type="button" class="btn btn-sm btn-cyber-outline py-0 px-2" @click="dismissPrivacy()">Got it</button>
            </div>
        </div>
    </div>

    <!-- Security & PGP Disclosure Modal -->
    <div x-show="showSecurityModal" x-cloak class="cyber-modal-backdrop" @click.self="showSecurityModal = false" @keydown.escape.window="showSecurityModal = false">
        <div class="cyber-modal p-4 p-md-5" style="max-width: 560px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 fw-bold mb-0"><i class="fa-solid fa-shield-halved text-info me-2"></i>Responsible Security Disclosure</h3>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" @click="showSecurityModal = false"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <p class="small text-light">Salisdev adheres to OWASP Top 10 best practices, strict CSRF protection, server-side secret isolation, and rate-limited APIs. If you discover a security vulnerability on <code>salisdev.com</code> or any managed platform, please report it responsibly:</p>
            <div class="p-3 rounded-3 font-mono small mb-3" style="background: #0B0F19; border: 1px solid rgba(6, 182, 212, 0.25);">
                <div><strong>Security Contact:</strong> {{ $siteSettings['contact_email'] ?? 'admin@salisdev.com' }}</div>
                <div><strong>Direct Escalation:</strong> +{{ $siteSettings['whatsapp_number'] ?? '67078743386' }}</div>
                <div><strong>Response SLA:</strong> &lt; 24 hours</div>
            </div>
            <button type="button" class="btn btn-cyber btn-sm" @click="showSecurityModal = false">Close</button>
        </div>
    </div>

    <!-- Case Study Modal -->
    <div x-show="selectedProject" x-cloak class="cyber-modal-backdrop" @click.self="selectedProject = null" @keydown.escape.window="selectedProject = null">
        <div class="cyber-modal p-4 p-md-5" x-show="selectedProject" x-transition>
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <span class="eyebrow mb-2" x-text="selectedProject ? categoryLabel(selectedProject.category) : ''"></span>
                    <h3 class="h4 fw-bold mb-0" x-text="selectedProject?.title"></h3>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px;" @click="selectedProject = null" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="d-flex flex-column gap-4">
                <div>
                    <h4 class="h6 font-mono text-info text-uppercase mb-2">{{ __('messages.modal_overview') }}</h4>
                    <p class="mb-0 text-light" x-text="selectedProject?.summary"></p>
                </div>

                <div class="p-3 rounded-3" style="background: rgba(11, 15, 25, 0.85); border: 1px solid rgba(6, 182, 212, 0.2);">
                    <h4 class="h6 font-mono text-warning text-uppercase mb-2"><i class="fa-solid fa-bolt me-2"></i>{{ __('messages.modal_challenge') }}</h4>
                    <p class="small mb-0" x-text="selectedProject?.challenge"></p>
                </div>

                <div class="p-3 rounded-3" style="background: rgba(11, 15, 25, 0.85); border: 1px solid rgba(6, 182, 212, 0.28);">
                    <h4 class="h6 font-mono text-info text-uppercase mb-2"><i class="fa-solid fa-diagram-project me-2"></i>{{ __('messages.modal_solution') }}</h4>
                    <p class="small mb-0 text-light" x-text="selectedProject?.solution"></p>
                </div>

                <!-- Impact Metrics & Interactive Architecture Viewer -->
                <template x-if="selectedProject?.impact_metrics && selectedProject.impact_metrics.length > 0">
                    <div>
                        <h4 class="h6 font-mono text-info text-uppercase mb-2"><i class="fa-solid fa-chart-line me-2"></i>Verified Impact & Performance Metrics</h4>
                        <div class="row g-2">
                            <template x-for="(metric, mIdx) in selectedProject.impact_metrics" :key="mIdx">
                                <div class="col-4">
                                    <div class="p-3 rounded-3 text-center h-100" style="background: rgba(6, 182, 212, 0.08); border: 1px solid rgba(6, 182, 212, 0.28);">
                                        <div class="fs-5 fw-bold text-info font-mono" x-text="metric.value"></div>
                                        <div class="small text-secondary" style="font-size: 0.72rem;" x-text="metric.label"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="selectedProject?.architecture_diagram">
                    <div>
                        <h4 class="h6 font-mono text-info text-uppercase mb-2"><i class="fa-solid fa-sitemap me-2"></i>System / Network Architecture Diagram</h4>
                        <img :src="selectedProject.architecture_diagram" :alt="selectedProject.title + ' Architecture'" loading="lazy" class="img-fluid rounded-3 border border-info border-opacity-25 w-100">
                    </div>
                </template>

                <template x-if="selectedProject?.gallery && selectedProject.gallery.length > 0">
                    <div>
                        <h4 class="h6 font-mono text-info text-uppercase mb-2"><i class="fa-solid fa-images me-2"></i>Project Gallery</h4>
                        <div class="row g-2">
                            <template x-for="(gImg, gIdx) in selectedProject.gallery" :key="gIdx">
                                <div class="col-6 col-md-4">
                                    <a :href="gImg.url" target="_blank" rel="noopener noreferrer">
                                        <img :src="gImg.url" :alt="gImg.caption || selectedProject.title" loading="lazy" class="img-fluid rounded-3 border border-secondary border-opacity-25 w-100" style="height: 110px; object-fit: cover;">
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <div>
                    <h4 class="h6 font-mono text-info text-uppercase mb-2">{{ __('messages.modal_tech') }}</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <template x-for="tech in (selectedProject?.tech_stack || [])" :key="tech">
                            <span class="tech-badge" x-text="tech"></span>
                        </template>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2 border-top border-secondary border-opacity-25">
                    <template x-if="selectedProject?.live_url">
                        <a :href="selectedProject.live_url" target="_blank" rel="noopener noreferrer" class="btn btn-cyber">
                            <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>{{ __('messages.modal_live') }}
                        </a>
                    </template>
                    <template x-if="selectedProject?.github_url">
                        <a :href="selectedProject.github_url" target="_blank" rel="noopener noreferrer" class="btn btn-cyber-outline">
                            <i class="fa-brands fa-github me-2"></i>{{ __('messages.modal_github') }}
                        </a>
                    </template>
                    <button type="button" class="btn btn-outline-info ms-auto"
                            @click="let title = selectedProject.title; selectedProject = null; openChat('Tell me more about the architecture of ' + title)">
                        <i class="fa-solid fa-robot me-1"></i>Ask AI about this
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Salisdev AI Assistant Widget -->
    <div class="ai-chat-panel" x-show="chatOpen" x-cloak x-transition>
        <!-- Header -->
        <div class="p-3 d-flex align-items-center justify-content-between border-bottom border-secondary border-opacity-25"
             style="background: linear-gradient(135deg, rgba(6, 182, 212, 0.16), rgba(59, 130, 246, 0.12));">
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                      style="width: 36px; height: 36px; background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712;">
                    <i class="fa-solid fa-robot"></i>
                </span>
                <div>
                    <div class="fw-bold text-white small">{{ __('messages.ai_title') }}</div>
                    <div class="font-mono" style="font-size: 0.68rem; color: #06B6D4;">
                        <span x-text="aiMode === 'live' ? '{{ __('messages.ai_status') }}' : 'Interactive Simulation Mode'"></span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button" class="btn btn-sm btn-outline-info py-0 px-2 font-mono" style="font-size: 0.7rem;" @click="showLeadForm = !showLeadForm" title="Request a Quote">
                    Quote
                </button>
                <button type="button" class="btn btn-sm btn-link text-secondary" @click="chatOpen = false" aria-label="Close chat">
                    <i class="fa-solid fa-xmark fs-6"></i>
                </button>
            </div>
        </div>

        <!-- Messages -->
        <div class="ai-messages" x-ref="chatScroll">
            <template x-for="(msg, idx) in messages" :key="idx">
                <div class="d-flex flex-column" :class="msg.role === 'user' ? 'align-items-end' : 'align-items-start'">
                    <div :class="msg.role === 'user' ? 'ai-bubble-user' : 'ai-bubble-bot'" x-html="formatMarkdown(msg.text)"></div>
                    <span class="text-secondary mt-1 px-1 font-mono" style="font-size: 0.65rem;" x-text="msg.time"></span>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="aiLoading" class="ai-bubble-bot">
                <div class="typing-dots"><span></span><span></span><span></span></div>
            </div>

            <!-- Inline Lead Capture Card -->
            <div x-show="showLeadForm" class="p-3 rounded-3" style="background: rgba(11, 15, 25, 0.96); border: 1px solid rgba(6, 182, 212, 0.45);">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-info"><i class="fa-solid fa-briefcase me-1"></i>Project Consultation Request</span>
                    <button type="button" class="btn-close btn-close-white btn-sm" @click="showLeadForm = false"></button>
                </div>
                <form @submit.prevent="submitLead">
                    <input type="text" x-model="leadForm.visitor_name" required class="form-control form-control-sm form-control-cyber mb-2" placeholder="Your Name">
                    <input type="text" x-model="leadForm.contact_info" required class="form-control form-control-sm form-control-cyber mb-2" placeholder="Email or WhatsApp (+670...)">
                    <textarea rows="2" x-model="leadForm.project_interest" required class="form-control form-control-sm form-control-cyber mb-2" placeholder="Project scope (Mobile App, AI, Network...)"></textarea>
                    <button type="submit" class="btn btn-sm btn-cyber w-100" :disabled="leadSubmitting">
                        <span x-show="!leadSubmitting">Send to Salistiao</span>
                        <span x-show="leadSubmitting">Saving...</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Quick Prompt Chips -->
        <div class="px-3 py-2 d-flex flex-wrap gap-1 border-top border-secondary border-opacity-25" style="background: rgba(11, 15, 25, 0.65);">
            <button type="button" class="ai-chip" @click="sendPrompt('{{ __('messages.ai_chip_1') }}')">{{ __('messages.ai_chip_1') }}</button>
            <button type="button" class="ai-chip" @click="sendPrompt('{{ __('messages.ai_chip_2') }}')">{{ __('messages.ai_chip_2') }}</button>
            <button type="button" class="ai-chip" @click="sendPrompt('{{ __('messages.ai_chip_3') }}')">{{ __('messages.ai_chip_3') }}</button>
        </div>

        <!-- Input Bar -->
        <form @submit.prevent="sendMessage" class="p-3 border-top border-secondary border-opacity-25 d-flex gap-2" style="background: rgba(11, 15, 25, 0.92);">
            <input type="text" x-model="chatInput" class="form-control form-control-sm form-control-cyber" placeholder="{{ __('messages.ai_placeholder') }}" :disabled="aiLoading">
            <button type="submit" class="btn btn-cyber btn-sm px-3" :disabled="aiLoading || !chatInput.trim()" aria-label="Send">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <!-- Floating Action Button -->
    <button type="button" class="ai-fab" @click="chatOpen = !chatOpen" aria-label="Toggle Salisdev AI Assistant">
        <i class="fa-solid fa-robot" x-show="!chatOpen"></i>
        <i class="fa-solid fa-xmark" x-show="chatOpen" x-cloak></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Alpine App Logic & Interactive Network Canvas -->
    <script>
        function salisdevApp() {
            const initialPortfolios = @json($portfolioItems);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            return {
                portfolios: initialPortfolios,
                activeCategory: 'all',
                selectedProject: null,
                showSecurityModal: false,
                showPrivacyNotice: !localStorage.getItem('salisdev_privacy_ok'),

                dismissPrivacy() {
                    this.showPrivacyNotice = false;
                    localStorage.setItem('salisdev_privacy_ok', '1');
                },

                requestProposal(tierName) {
                    this.contactForm.subject = 'Proposal Request: ' + tierName;
                    document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
                },

                // Contact Form
                contactForm: { name: '', email: '', subject: '', message: '' },
                contactSubmitting: false,
                contactSuccess: '',
                contactError: '',

                // AI Chat State
                chatOpen: false,
                chatInput: '',
                aiLoading: false,
                aiMode: 'live',
                showLeadForm: false,
                leadSubmitting: false,
                leadForm: { visitor_name: '', contact_info: '', project_interest: '' },
                messages: [
                    {
                        role: 'model',
                        text: 'Hello! I am the **Salisdev AI Assistant** for **Salistiao Alfaya Cardoso** (Dili, Timor-Leste). Ask me about mobile apps (*Prontu Servi*), Gemini AI solutions, MikroTik/Cisco & ZKTeco network engineering, or request a project quote!',
                        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                    }
                ],

                get filteredPortfolios() {
                    if (this.activeCategory === 'all') return this.portfolios;
                    return this.portfolios.filter(p => p.category === this.activeCategory);
                },

                categoryLabel(cat) {
                    const map = {
                        mobile: 'Mobile Apps',
                        ai: 'AI Solutions',
                        network_security: 'Network & Security',
                        web: 'Enterprise Web'
                    };
                    return map[cat] || cat;
                },

                categoryIcon(cat) {
                    const map = {
                        mobile: 'fa-mobile-screen-button',
                        ai: 'fa-brain',
                        network_security: 'fa-network-wired',
                        web: 'fa-server'
                    };
                    return map[cat] || 'fa-code';
                },

                openCaseStudy(project) {
                    this.selectedProject = project;
                    if (project?.id) {
                        fetch('/api/portfolios/' + project.id + '/view', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                        }).catch(() => {});
                    }
                },

                openChat(initialPrompt = null) {
                    this.chatOpen = true;
                    this.scrollChat();
                    if (initialPrompt) {
                        this.sendPrompt(initialPrompt);
                    }
                },

                scrollChat() {
                    this.$nextTick(() => {
                        if (this.$refs.chatScroll) {
                            this.$refs.chatScroll.scrollTop = this.$refs.chatScroll.scrollHeight;
                        }
                    });
                },

                nowTime() {
                    return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                },

                formatMarkdown(raw) {
                    if (!raw) return '';
                    let escaped = raw
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;');
                    escaped = escaped
                        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                        .replace(/(^|\n)\s*[-*]\s+/g, '$1• ')
                        .replace(/\*([^*\n]+)\*/g, '<em>$1</em>')
                        .replace(/`([^`]+)`/g, '<code class="px-1 rounded bg-dark text-info">$1</code>')
                        .replace(/\n/g, '<br>');
                    return escaped;
                },

                sendPrompt(text) {
                    this.chatInput = text;
                    this.sendMessage();
                },

                async sendMessage() {
                    const text = this.chatInput.trim();
                    if (!text || this.aiLoading) return;

                    this.messages.push({ role: 'user', text, time: this.nowTime() });
                    this.chatInput = '';
                    this.aiLoading = true;
                    this.scrollChat();

                    const history = this.messages.slice(-8).map(m => ({
                        role: m.role === 'user' ? 'user' : 'model',
                        text: m.text
                    }));

                    try {
                        const res = await fetch('/api/chat', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ message: text, history })
                        });

                        const data = await res.json();

                        if (res.ok && data.reply) {
                            this.aiMode = data.mode === 'simulation' ? 'simulation' : 'live';
                            let replyText = data.reply;

                            if (data.show_lead_form) {
                                this.showLeadForm = true;
                            }

                            this.messages.push({ role: 'model', text: replyText, time: this.nowTime() });
                        } else {
                            this.aiMode = 'simulation';
                            this.messages.push({ role: 'model', text: this.simulateReply(text), time: this.nowTime() });
                        }
                    } catch (err) {
                        this.aiMode = 'simulation';
                        this.messages.push({ role: 'model', text: this.simulateReply(text), time: this.nowTime() });
                    } finally {
                        this.aiLoading = false;
                        this.scrollChat();
                    }
                },

                simulateReply(prompt) {
                    const q = prompt.toLowerCase();
                    if (q.includes('quote') || q.includes('hire') || q.includes('price') || q.includes('cost') || q.includes('orsamentu') || q.includes('orçamento') || q.includes('penawaran')) {
                        this.showLeadForm = true;
                        return 'I would be glad to help you request a project quote from **Salistiao Alfaya Cardoso**! Please fill out the quick **Project Consultation Request** form below (Name, Email/WhatsApp, and Project Scope), or message directly on WhatsApp at **+670 7874 3386**.';
                    }
                    if (q.includes('mobile') || q.includes('android') || q.includes('ios') || q.includes('prontu')) {
                        return '**Mobile Engineering at Salisdev:**\n- **Prontu Servi (Super App):** Cross-platform Android & iOS ride-hailing, delivery, and on-demand platform built with Flutter, Kotlin, Swift, and Laravel API.\n- Native & cross-platform architecture with real-time GPS tracking and offline resilience.\n\nWould you like to discuss a mobile app project?';
                    }
                    if (q.includes('network') || q.includes('security') || q.includes('mikrotik') || q.includes('cisco') || q.includes('zkteco') || q.includes('rede') || q.includes('jaringan')) {
                        return '**Network & Cybersecurity Services:**\n- **Enterprise Routing & Switching:** MikroTik & Cisco architecture, VLAN segmentation, and dual-WAN failover.\n- **ZKTeco Biometric Integration:** Direct IP (`192.168.x.x`) hardware-to-web attendance dashboards.\n- **Cybersecurity:** OWASP penetration testing, Linux/cPanel/aaPanel hardening, Docker, and SSL/WAF defense.';
                    }
                    if (q.includes('ai') || q.includes('gemini') || q.includes('chatbot') || q.includes('rag')) {
                        return '**AI & Automation Engineering:**\nSalisdev builds production **Google Gemini 2.5 Flash** assistants, RAG knowledge bases, and automated enterprise workflows grounded in your live MySQL/PostgreSQL data with multilingual support (EN, TET, PT, ID).';
                    }
                    return 'Thanks for reaching out to **Salisdev** (`salisdev.com`)! Salistiao specializes in **Android & iOS Development**, **Gemini AI Automation**, **MikroTik/Cisco Network Engineering**, and **Enterprise Laravel Systems** (`koperativa.salisdev.com`, `merkadu.salisdev.com`).\n\nAsk about any project or click **Quote** above to connect directly!';
                },

                async submitLead() {
                    this.leadSubmitting = true;
                    try {
                        const summary = this.messages.slice(-4).map(m => `${m.role}: ${m.text}`).join('\n');
                        const res = await fetch('/api/leads', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                ...this.leadForm,
                                conversation_summary: summary
                            })
                        });

                        if (res.ok) {
                            this.showLeadForm = false;
                            this.leadForm = { visitor_name: '', contact_info: '', project_interest: '' };
                            this.messages.push({
                                role: 'model',
                                text: '✅ **Request Saved!** Salistiao has received your project details and will follow up shortly. You can also reach him immediately on WhatsApp: **+670 7874 3386**.',
                                time: this.nowTime()
                            });
                        } else {
                            this.messages.push({
                                role: 'model',
                                text: 'Please check your Name, Contact Info, and Project Scope and try again, or reach out via WhatsApp at **+670 7874 3386**.',
                                time: this.nowTime()
                            });
                        }
                    } catch (e) {
                        this.messages.push({
                            role: 'model',
                            text: 'Could not reach the server right now. Please message Salistiao directly on WhatsApp: **+670 7874 3386**.',
                            time: this.nowTime()
                        });
                    } finally {
                        this.leadSubmitting = false;
                        this.scrollChat();
                    }
                },

                async submitContact() {
                    this.contactSubmitting = true;
                    this.contactSuccess = '';
                    this.contactError = '';
                    try {
                        const res = await fetch('/contact', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify(this.contactForm)
                        });
                        const data = await res.json();
                        if (res.ok) {
                            this.contactSuccess = data.message || '{{ __('messages.contact_success') }}';
                            this.contactForm = { name: '', email: '', subject: '', message: '' };
                        } else {
                            this.contactError = data.message || 'Please check all required fields.';
                        }
                    } catch (e) {
                        this.contactError = 'Unable to send right now. Please try WhatsApp below.';
                    } finally {
                        this.contactSubmitting = false;
                    }
                },

                whatsappComposeUrl() {
                    const msg = this.contactForm.name
                        ? `Hello Salistiao, I am ${this.contactForm.name}. Subject: ${this.contactForm.subject || 'Project Inquiry'}. ${this.contactForm.message}`
                        : 'Hello Salistiao, I visited salisdev.com and would like to discuss a project.';
                    return 'https://wa.me/67078743386?text=' + encodeURIComponent(msg);
                }
            };
        }

        // Animated Cyber Network-Node Canvas
        (function initNetworkCanvas() {
            const canvas = document.getElementById('network-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width, height, nodes = [];

            function resize() {
                width = canvas.width = canvas.offsetWidth;
                height = canvas.height = canvas.offsetHeight;
                const count = Math.min(55, Math.floor((width * height) / 18000));
                nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    r: Math.random() * 2 + 1.2
                }));
            }

            function draw() {
                ctx.clearRect(0, 0, width, height);
                for (let i = 0; i < nodes.length; i++) {
                    const a = nodes[i];
                    a.x += a.vx;
                    a.y += a.vy;
                    if (a.x < 0 || a.x > width) a.vx *= -1;
                    if (a.y < 0 || a.y > height) a.vy *= -1;

                    ctx.beginPath();
                    ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(6, 182, 212, 0.75)';
                    ctx.fill();

                    for (let j = i + 1; j < nodes.length; j++) {
                        const b = nodes[j];
                        const dist = Math.hypot(a.x - b.x, a.y - b.y);
                        if (dist < 145) {
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.strokeStyle = `rgba(59, 130, 246, ${(1 - dist / 145) * 0.28})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(draw);
            }

            window.addEventListener('resize', resize);
            resize();
            draw();
        })();
    </script>
</body>
</html>
