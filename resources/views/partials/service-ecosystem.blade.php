@php
    $locale = app()->getLocale();
    $defaultPillars = collect([
        (object) [
            'slug' => 'build-ai-software',
            'pillar_tag' => 'BUILD',
            'title' => __('messages.pillar_build_title'),
            'subtitle' => __('messages.pillar_build_sub'),
            'description' => __('messages.pillar_build_desc'),
            'capabilities' => ['Android & iOS Apps (Flutter, Kotlin, Swift)', 'Custom Gemini LLM & RAG Chatbots', 'Enterprise Laravel & MySQL Platforms', 'Intelligent Data Dashboards'],
            'icon' => 'fa-solid fa-cubes',
            'cta_text' => __('messages.pillar_build_cta'),
            'cta_action' => 'filter_portfolio',
            'cta_param' => 'mobile',
        ],
        (object) [
            'slug' => 'run-automation-network',
            'pillar_tag' => 'RUN',
            'title' => __('messages.pillar_run_title'),
            'subtitle' => __('messages.pillar_run_sub'),
            'description' => __('messages.pillar_run_desc'),
            'capabilities' => ['AI Workflow & API Orchestration', 'MikroTik & Cisco Routing & VLANs', 'ZKTeco Biometric / IoT Pipelines', 'Cloud, Docker & cPanel/Linux Ops'],
            'icon' => 'fa-solid fa-diagram-project',
            'cta_text' => __('messages.pillar_run_cta'),
            'cta_action' => 'open_ai',
            'cta_param' => 'How do you combine AI workflow automation with enterprise network infrastructure?',
        ],
        (object) [
            'slug' => 'secure-cybersecurity',
            'pillar_tag' => 'SECURE',
            'title' => __('messages.pillar_secure_title'),
            'subtitle' => __('messages.pillar_secure_sub'),
            'description' => __('messages.pillar_secure_desc'),
            'capabilities' => ['OWASP Top 10 Penetration Testing', 'Zero-Trust VLAN & Firewall / WAF', 'Linux & cPanel Server Hardening', 'SSL/TLS Enforcement & Audit Trails'],
            'icon' => 'fa-solid fa-shield-halved',
            'cta_text' => __('messages.pillar_secure_cta'),
            'cta_action' => 'filter_portfolio',
            'cta_param' => 'network_security',
        ],
    ]);

    $pillarsList = isset($servicePillars) && count($servicePillars) > 0 ? $servicePillars : $defaultPillars;

    $pillarStyles = [
        'BUILD' => ['accent' => '#06B6D4', 'badge' => 'rgba(6, 182, 212, 0.16)', 'border' => 'rgba(6, 182, 212, 0.45)'],
        'RUN' => ['accent' => '#3B82F6', 'badge' => 'rgba(59, 130, 246, 0.16)', 'border' => 'rgba(59, 130, 246, 0.45)'],
        'SECURE' => ['accent' => '#10B981', 'badge' => 'rgba(16, 185, 129, 0.16)', 'border' => 'rgba(16, 185, 129, 0.45)'],
    ];
@endphp

<section id="expertise" class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow mb-3">{{ __('messages.ecosystem_eyebrow') }}</div>
            <h2 class="display-6 fw-bold mb-3">{{ __('messages.ecosystem_title') }}</h2>
            <p class="mx-auto" style="max-width: 720px;">{{ __('messages.ecosystem_subtitle') }}</p>
        </div>

        <!-- Visual Interconnected Feedback Loop Diagram (BUILD -> RUN -> SECURE -> BUILD) -->
        <div class="cyber-card p-3 p-md-4 mb-5">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-3 font-mono small">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background: rgba(6, 182, 212, 0.14); border: 1px solid rgba(6, 182, 212, 0.45); color: #38BDF8;">
                    <i class="fa-solid fa-cubes"></i>
                    <span>01. BUILD • AI Software</span>
                </div>
                <i class="fa-solid fa-arrow-right text-info d-none d-md-inline"></i>
                <i class="fa-solid fa-arrow-down text-info d-md-none"></i>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background: rgba(59, 130, 246, 0.14); border: 1px solid rgba(59, 130, 246, 0.45); color: #60A5FA;">
                    <i class="fa-solid fa-diagram-project"></i>
                    <span>02. RUN • AI Workflows & Network</span>
                </div>
                <i class="fa-solid fa-arrow-right text-primary d-none d-md-inline"></i>
                <i class="fa-solid fa-arrow-down text-primary d-md-none"></i>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.45); color: #34D399;">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>03. SECURE • Cybersecurity</span>
                </div>
                <span class="text-secondary d-none d-lg-inline" title="Continuous Security & Telemetry Loop">
                    <i class="fa-solid fa-rotate text-info ms-1 me-1"></i>{{ __('messages.ecosystem_loop_label') }}
                </span>
            </div>
        </div>

        <!-- 3 Interconnected Core Pillar Cards -->
        <div class="row g-4">
            @foreach ($pillarsList as $idx => $pillar)
                @php
                    $tag = strtoupper($pillar->pillar_tag ?? 'BUILD');
                    $st = $pillarStyles[$tag] ?? $pillarStyles['BUILD'];
                    // Use localized copy for non-English visitors when matching canonical slugs
                    $title = $pillar->title;
                    $subtitle = $pillar->subtitle;
                    $desc = $pillar->description;
                    $ctaText = $pillar->cta_text;
                    if ($locale !== 'en') {
                        if ($tag === 'BUILD') {
                            $title = __('messages.pillar_build_title');
                            $subtitle = __('messages.pillar_build_sub');
                            $desc = __('messages.pillar_build_desc');
                            $ctaText = __('messages.pillar_build_cta');
                        } elseif ($tag === 'RUN') {
                            $title = __('messages.pillar_run_title');
                            $subtitle = __('messages.pillar_run_sub');
                            $desc = __('messages.pillar_run_desc');
                            $ctaText = __('messages.pillar_run_cta');
                        } elseif ($tag === 'SECURE') {
                            $title = __('messages.pillar_secure_title');
                            $subtitle = __('messages.pillar_secure_sub');
                            $desc = __('messages.pillar_secure_desc');
                            $ctaText = __('messages.pillar_secure_cta');
                        }
                    }
                @endphp
                <div class="col-lg-4">
                    <div class="cyber-card h-100 p-4 d-flex flex-column position-relative" style="border-color: {{ $st['border'] }};">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="expertise-icon" style="color: {{ $st['accent'] }}; border-color: {{ $st['border'] }}; background: {{ $st['badge'] }};">
                                <i class="{{ $pillar->icon }}"></i>
                            </div>
                            <span class="px-3 py-1 rounded-pill font-mono fw-bold"
                                  style="font-size: 0.72rem; color: {{ $st['accent'] }}; background: {{ $st['badge'] }}; border: 1px solid {{ $st['border'] }};">
                                AREA 0{{ $idx + 1 }} • {{ $tag }}
                            </span>
                        </div>

                        <h3 class="h5 fw-bold mb-1">{{ $title }}</h3>
                        @if ($subtitle)
                            <div class="small font-mono mb-3" style="color: {{ $st['accent'] }}; font-size: 0.76rem;">{{ $subtitle }}</div>
                        @endif

                        <p class="small mb-4">{{ $desc }}</p>

                        @if (is_array($pillar->capabilities) && count($pillar->capabilities) > 0)
                            <ul class="list-unstyled small d-flex flex-column gap-2 mb-4 flex-grow-1">
                                @foreach ($pillar->capabilities as $cap)
                                    <li class="d-flex align-items-start gap-2 text-light">
                                        <i class="fa-solid fa-check mt-1" style="color: {{ $st['accent'] }};"></i>
                                        <span>{{ $cap }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="d-flex gap-2 mt-auto pt-3 border-top border-secondary border-opacity-25">
                            @if ($ctaText)
                                <button type="button" class="btn btn-sm btn-cyber-outline flex-grow-1"
                                        @click="triggerSlideAction(@js($pillar->cta_action), null, @js($pillar->cta_param))">
                                    {{ $ctaText }} <i class="fa-solid fa-arrow-right ms-1" style="color: {{ $st['accent'] }};"></i>
                                </button>
                            @endif
                            <button type="button" class="btn btn-sm btn-outline-info" title="Ask Salisdev AI about {{ $tag }}"
                                    @click="openChat('How does Salisdev {{ $tag }} pillar ({{ $title }}) connect with the rest of your ecosystem?')">
                                <i class="fa-solid fa-robot"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
