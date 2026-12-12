<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salistiao Alfaya Cardoso — Company Profile & Engineering CV | SalisDev</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #0B0F19; color: #E5E7EB; font-family: 'Inter', -apple-system, sans-serif; }
        .dossier { max-width: 920px; margin: 2rem auto; background: #111827; border: 1px solid rgba(6, 182, 212, 0.3); border-radius: 1rem; padding: 2.5rem; }
        .badge-cyber { background: rgba(6, 182, 212, 0.14); color: #38BDF8; border: 1px solid rgba(6, 182, 212, 0.3); font-size: 0.78rem; padding: 0.25rem 0.6rem; border-radius: 0.4rem; }
        .section-h { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.12em; color: #06B6D4; border-bottom: 1px solid rgba(6, 182, 212, 0.25); padding-bottom: 0.45rem; margin-bottom: 1rem; font-weight: 700; }
        @media print {
            body { background: #FFFFFF !important; color: #111827 !important; }
            .no-print { display: none !important; }
            .dossier { border: none !important; box-shadow: none !important; background: #FFFFFF !important; margin: 0 !important; padding: 0.5rem !important; max-width: 100% !important; }
            h1, h2, h3, h4, .text-white { color: #0F172A !important; }
            .text-secondary, .text-light { color: #334155 !important; }
            .badge-cyber { background: #E0F2FE !important; color: #0369A1 !important; border-color: #7DD3FC !important; }
            .card-print { background: #F8FAFC !important; border: 1px solid #CBD5E1 !important; }
        }
    </style>
</head>
<body>
    <div class="container py-3 no-print d-flex justify-content-between align-items-center" style="max-width: 920px;">
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-info">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to salisdev.com
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-info fw-semibold text-dark px-4">
            <i class="fa-solid fa-file-pdf me-2"></i>Download / Print PDF Dossier
        </button>
    </div>

    <div class="dossier">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 mb-4 border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev" height="58" class="no-print">
                <div>
                    <h1 class="h3 fw-bold text-white mb-1">Salistiao Alfaya Cardoso</h1>
                    <div class="text-info fw-semibold">Android & iOS Developer • AI Engineer • Network & Security Specialist</div>
                    <div class="small text-secondary">Founder, Salisdev (salisdev.com) — Dili, Timor-Leste</div>
                </div>
            </div>
            <div class="small text-md-end">
                <div><strong>Web:</strong> https://salisdev.com</div>
                <div><strong>WhatsApp:</strong> +{{ $settings['whatsapp_number'] ?? '67078743386' }}</div>
                <div><strong>GitHub:</strong> salislolucardoso4-source</div>
                <div><strong>Languages:</strong> EN • TET • PT • ID</div>
            </div>
        </div>

        <!-- Executive Summary -->
        <div class="mb-4">
            <div class="section-h">Executive Profile</div>
            <p class="small mb-0">
                {{ $settings['site_tagline'] ?? 'Architecting Intelligent Mobile Apps, AI Automation & Resilient Networks.' }}
                Full-spectrum systems engineer specializing in cross-platform mobile apps (Flutter, Kotlin, Swift), database-grounded Google Gemini AI & RAG automation, enterprise MikroTik & Cisco network engineering, ZKTeco biometric IoT integration, and OWASP cybersecurity hardening.
            </p>
        </div>

        <!-- Core Competencies -->
        <div class="mb-4">
            <div class="section-h">Core Engineering Capabilities</div>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 card-print" style="background: rgba(11,15,25,0.7); border: 1px solid rgba(6,182,212,0.2);">
                        <strong class="text-white d-block mb-1">Android & iOS Development</strong>
                        Flutter, Dart, Kotlin, Swift, Firebase, WebSockets, real-time GPS dispatch, REST APIs.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 card-print" style="background: rgba(11,15,25,0.7); border: 1px solid rgba(6,182,212,0.2);">
                        <strong class="text-white d-block mb-1">Artificial Intelligence & Automation</strong>
                        Google Gemini API, RAG knowledge pipelines, multilingual chatbots, workflow automation, Python.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 card-print" style="background: rgba(11,15,25,0.7); border: 1px solid rgba(6,182,212,0.2);">
                        <strong class="text-white d-block mb-1">Network Engineering & IoT</strong>
                        MikroTik RouterOS, Cisco IOS, VLAN segmentation, dual-WAN failover, ZKTeco biometric IP integration.
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 card-print" style="background: rgba(11,15,25,0.7); border: 1px solid rgba(6,182,212,0.2);">
                        <strong class="text-white d-block mb-1">Cybersecurity, Cloud & Enterprise Web</strong>
                        OWASP Top 10 audits, Linux/cPanel/aaPanel hardening, Docker, WAF/SSL, Laravel 12 & MySQL 8.
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Case Studies (Live from CMS) -->
        <div class="mb-4">
            <div class="section-h">Selected Enterprise Projects</div>
            <div class="d-flex flex-column gap-3">
                @foreach ($portfolios as $p)
                    <div class="p-3 rounded-3 card-print" style="background: rgba(11,15,25,0.7); border: 1px solid rgba(6,182,212,0.2);">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <strong class="text-white">{{ $p->title }}</strong>
                            <span class="badge-cyber">{{ strtoupper(str_replace('_', ' ', $p->category)) }}</span>
                        </div>
                        <p class="small mb-2">{{ $p->summary }}</p>
                        @if (is_array($p->impact_metrics) && count($p->impact_metrics) > 0)
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                @foreach ($p->impact_metrics as $m)
                                    <span class="small text-info"><strong>{{ $m['value'] ?? '' }}</strong> {{ $m['label'] ?? '' }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="d-flex flex-wrap gap-1">
                            @foreach (($p->tech_stack ?? []) as $tech)
                                <span class="badge-cyber">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Strategic Partners -->
        @if ($partners->isNotEmpty())
        <div class="mb-3">
            <div class="section-h">Clients, Institutions & Strategic Partners</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($partners as $partner)
                    <span class="badge-cyber">{{ $partner->name }} @if($partner->category) — {{ $partner->category }} @endif</span>
                @endforeach
            </div>
        </div>
        @endif

        <div class="text-center small text-secondary pt-3 mt-4 border-top border-secondary border-opacity-25">
            Generated dynamically from live CMS data at https://salisdev.com/cv • {{ now()->format('F Y') }}
        </div>
    </div>
</body>
</html>
