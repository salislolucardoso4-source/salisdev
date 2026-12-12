@php
    $fallbackSlides = collect([
        (object) [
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
        ],
    ]);

    $heroSlides = isset($sliders) && count($sliders) > 0 ? $sliders : $fallbackSlides;
    $slideTitles = $heroSlides->map(fn ($s) => $s->badge_text ?: \Illuminate\Support\Str::limit($s->title, 22))->values()->all();
@endphp

<header id="top" class="hero-slider-wrapper position-relative overflow-hidden">
    <!-- Persistent Animated Network-Node Cyber Grid Layer -->
    <canvas id="network-canvas" aria-hidden="true"></canvas>
    <div class="hero-glow" aria-hidden="true"></div>

    <!-- Animated Autoplay Progress Bar -->
    <div class="hero-progress-track" aria-hidden="true">
        <div class="hero-progress-fill" id="heroProgressFill"></div>
    </div>

    <div class="swiper salisdevHeroSwiper">
        <div class="swiper-wrapper">
            @foreach ($heroSlides as $index => $slide)
                @php
                    $bgUrl = $slide->background_image ? asset('storage/' . ltrim($slide->background_image, '/')) : null;
                    $opacity = max(0, min(100, (int) ($slide->overlay_opacity ?? 75))) / 100;
                @endphp
                <div class="swiper-slide hero-slide-item d-flex align-items-center"
                     @if ($bgUrl) style="background-image: url('{{ $bgUrl }}'); background-size: cover; background-position: center;" @endif>
                    @if ($bgUrl)
                        <div class="position-absolute top-0 start-0 w-100 h-100"
                             style="background: rgba(11, 15, 25, {{ $opacity }}); z-index: 1;"></div>
                    @endif

                    <div class="container position-relative" style="z-index: 2;">
                        <div class="row align-items-center g-5">
                            <div class="col-lg-7">
                                @if ($slide->badge_text)
                                    <div class="eyebrow mb-4 hero-anim hero-anim-1" data-swiper-parallax="-120">
                                        <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background: #06B6D4; box-shadow: 0 0 10px #06B6D4;"></span>
                                        {{ $slide->badge_text }}
                                    </div>
                                @endif

                                <h1 class="display-4 fw-bold mb-4 lh-sm hero-anim hero-anim-2" data-swiper-parallax="-220">
                                    {{ $slide->title }}
                                </h1>

                                @if ($slide->subtitle)
                                    <p class="lead mb-4 hero-anim hero-anim-3" style="color: #CBD5E1; max-width: 620px;" data-swiper-parallax="-300">
                                        {{ $slide->subtitle }}
                                    </p>
                                @endif

                                <div class="d-flex flex-wrap gap-3 mb-5 hero-anim hero-anim-4" data-swiper-parallax="-360">
                                    @if ($slide->primary_btn_text)
                                        <button type="button"
                                                class="btn btn-cyber btn-lg px-4 py-3 rounded-3"
                                                @click="triggerSlideAction(@js($slide->primary_btn_action), @js($slide->primary_btn_link), @js($slide->primary_btn_param))">
                                            <i class="fa-solid {{ $slide->primary_btn_action === 'open_ai' ? 'fa-robot' : 'fa-layer-group' }} me-2"></i>{{ $slide->primary_btn_text }}
                                        </button>
                                    @endif

                                    @if ($slide->secondary_btn_text)
                                        <button type="button"
                                                class="btn btn-cyber-outline btn-lg px-4 py-3 rounded-3"
                                                @click="triggerSlideAction(@js($slide->secondary_btn_action), @js($slide->secondary_btn_link), @js($slide->secondary_btn_param))">
                                            <i class="fa-solid {{ $slide->secondary_btn_action === 'open_ai' ? 'fa-robot text-info' : 'fa-arrow-right text-info' }} me-2"></i>{{ $slide->secondary_btn_text }}
                                        </button>
                                    @endif
                                </div>

                                <div class="row g-3 pt-2 border-top border-secondary border-opacity-25 hero-anim hero-anim-4">
                                    <div class="col-4">
                                        <div class="fs-5 fw-bold text-white font-mono">Android & iOS</div>
                                        <div class="small text-secondary">Flutter • Kotlin • Swift</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="fs-5 fw-bold text-white font-mono">AI Model &amp; LLM</div>
                                        <div class="small text-secondary">n8n • RAG • Automation</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="fs-5 fw-bold text-white font-mono">NetSec</div>
                                        <div class="small text-secondary">Fortinet • Cloudflare • Cisco</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Interactive Cyber Terminal Card -->
                            <div class="col-lg-5 d-none d-lg-block" data-swiper-parallax="-160">
                                <div class="terminal-window">
                                    <div class="terminal-bar">
                                        <span class="terminal-dot bg-danger"></span>
                                        <span class="terminal-dot bg-warning"></span>
                                        <span class="terminal-dot bg-success"></span>
                                        <span class="ms-2 small font-mono text-secondary">salisdev@dili-tl: ~/pillar-0{{ $index + 1 }}</span>
                                    </div>
                                    <div class="p-4 font-mono small" style="line-height: 1.8;">
                                        <div class="text-info">$ whoami</div>
                                        <div class="text-light mb-2">Salistiao Alfaya Cardoso — Lead Systems Architect</div>

                                        <div class="text-info">$ cat /etc/salisdev/capabilities.json</div>
                                        <pre class="text-secondary mb-3 p-3 rounded-3" style="background: rgba(17, 24, 39, 0.9); border: 1px solid rgba(6, 182, 212, 0.16); overflow-x: auto;">{
  "mobile": ["Flutter", "Kotlin", "Swift"],
  "ai": ["AI Models &amp; LLMs", "n8n", "RAG"],
  "network": ["Fortinet", "Cisco", "MikroTik"],
  "security": ["Cloudflare", "OWASP", "WAF/SSL"],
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
                </div>
            @endforeach
        </div>

        <!-- Custom Cyber-Glow Navigation Arrows -->
        <button type="button" class="hero-nav-btn hero-prev" aria-label="Previous slide">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button type="button" class="hero-nav-btn hero-next" aria-label="Next slide">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <!-- Clickable Pagination Bullets with Slide Titles -->
        <div class="container position-relative" style="z-index: 10;">
            <div class="hero-pagination-bar swiper-pagination"></div>
        </div>
    </div>
</header>

<style>
    .hero-slider-wrapper {
        min-height: 92vh;
        padding-top: 7.2rem;
        background: radial-gradient(circle at 20% 20%, rgba(6, 182, 212, 0.08), #0B0F19 65%);
    }
    .hero-slide-item {
        min-height: 82vh;
        padding: 2.5rem 0 5.5rem;
        position: relative;
    }
    .hero-progress-track {
        position: absolute;
        top: 104px;
        left: 0;
        width: 100%;
        height: 3px;
        background: rgba(6, 182, 212, 0.14);
        z-index: 15;
    }
    .hero-progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, #06B6D4, #3B82F6);
        box-shadow: 0 0 12px rgba(6, 182, 212, 0.7);
        transition: width 0.1s linear;
    }
    .hero-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 12;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(11, 15, 25, 0.72);
        border: 1px solid rgba(6, 182, 212, 0.45);
        color: #06B6D4;
        display: none;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        backdrop-filter: blur(8px);
    }
    @media (min-width: 1200px) {
        .hero-nav-btn { display: inline-flex; }
    }
    .hero-nav-btn:hover {
        background: rgba(6, 182, 212, 0.2);
        color: #FFFFFF;
        box-shadow: 0 0 22px rgba(6, 182, 212, 0.55);
    }
    .hero-prev { left: 1.25rem; }
    .hero-next { right: 1.25rem; }

    .hero-pagination-bar {
        position: relative !important;
        bottom: 1.75rem !important;
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        justify-content: flex-start;
    }
    .hero-pagination-bar .swiper-pagination-bullet {
        width: auto;
        height: auto;
        border-radius: 999px;
        padding: 0.32rem 0.85rem;
        background: rgba(17, 24, 39, 0.8);
        border: 1px solid rgba(6, 182, 212, 0.24);
        color: #9CA3AF;
        opacity: 1;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        transition: all 0.25s ease;
    }
    .hero-pagination-bar .swiper-pagination-bullet-active {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.25), rgba(59, 130, 246, 0.25));
        border-color: #06B6D4;
        color: #F9FAFB;
        box-shadow: 0 0 14px rgba(6, 182, 212, 0.35);
    }

    /* Staggered Revolution-Style Text Reveal */
    .hero-anim {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 0.65s ease, transform 0.65s ease;
    }
    .swiper-slide-active .hero-anim {
        opacity: 1;
        transform: translateY(0);
    }
    .swiper-slide-active .hero-anim-1 { transition-delay: 0.1s; }
    .swiper-slide-active .hero-anim-2 { transition-delay: 0.22s; }
    .swiper-slide-active .hero-anim-3 { transition-delay: 0.34s; }
    .swiper-slide-active .hero-anim-4 { transition-delay: 0.46s; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') return;
        const slideTitles = @json($slideTitles);
        const progressEl = document.getElementById('heroProgressFill');

        new Swiper('.salisdevHeroSwiper', {
            speed: 850,
            parallax: true,
            loop: slideTitles.length > 1,
            autoplay: slideTitles.length > 1 ? {
                delay: 6500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            } : false,
            navigation: {
                nextEl: '.hero-next',
                prevEl: '.hero-prev',
            },
            pagination: {
                el: '.hero-pagination-bar',
                clickable: true,
                renderBullet: function (index, className) {
                    const label = slideTitles[index] || ('Slide ' + (index + 1));
                    return '<span class="' + className + '">0' + (index + 1) + ' • ' + label + '</span>';
                }
            },
            on: {
                autoplayTimeLeft(s, time, progress) {
                    if (progressEl) {
                        progressEl.style.width = ((1 - progress) * 100).toFixed(1) + '%';
                    }
                }
            }
        });
    });
</script>
