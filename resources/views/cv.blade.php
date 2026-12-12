<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cvProfile->full_name ?? 'Salistiao Alfaya Cardoso' }} — Curriculum Vitae & Company Profile | SalisDev</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #0B0F19; color: #E5E7EB; font-family: 'Inter', -apple-system, sans-serif; }
        .dossier { max-width: 960px; margin: 2rem auto; background: #111827; border: 1px solid rgba(6, 182, 212, 0.3); border-radius: 1rem; padding: 2.5rem; }
        .badge-cyber { background: rgba(6, 182, 212, 0.14); color: #38BDF8; border: 1px solid rgba(6, 182, 212, 0.3); font-size: 0.76rem; padding: 0.22rem 0.58rem; border-radius: 0.4rem; }
        .section-h { font-size: 0.84rem; text-transform: uppercase; letter-spacing: 0.12em; color: #06B6D4; border-bottom: 1px solid rgba(6, 182, 212, 0.25); padding-bottom: 0.45rem; margin-bottom: 1rem; font-weight: 700; }
        .cv-item { background: rgba(11, 15, 25, 0.72); border: 1px solid rgba(6, 182, 212, 0.18); border-radius: 0.65rem; padding: 0.9rem 1.05rem; }
        .timeline-dot { width: 8px; height: 8px; border-radius: 50%; background: #06B6D4; display: inline-block; margin-right: 0.4rem; }
        @media print {
            body { background: #FFFFFF !important; color: #111827 !important; font-size: 11px; }
            .no-print { display: none !important; }
            .dossier { border: none !important; box-shadow: none !important; background: #FFFFFF !important; margin: 0 !important; padding: 0.25rem !important; max-width: 100% !important; }
            h1, h2, h3, h4, .text-white { color: #0F172A !important; }
            .text-secondary, .text-light { color: #334155 !important; }
            .text-info { color: #0369A1 !important; }
            .badge-cyber { background: #E0F2FE !important; color: #0369A1 !important; border-color: #7DD3FC !important; }
            .cv-item { background: #F8FAFC !important; border: 1px solid #CBD5E1 !important; break-inside: avoid; }
        }
    </style>
</head>
<body>
    @php
        $experiences = $cvEntries['experience'] ?? collect();
        $educations = $cvEntries['education'] ?? collect();
        $certifications = $cvEntries['certification'] ?? collect();
        $publications = $cvEntries['publication'] ?? collect();
        $organizations = $cvEntries['organization'] ?? collect();
    @endphp

    <div class="container py-3 no-print d-flex justify-content-between align-items-center flex-wrap gap-2" style="max-width: 960px;">
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-info">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to salisdev.com
        </a>
        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('admin.cv.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit CV in Admin
                </a>
            @endauth
            <button type="button" onclick="window.print()" class="btn btn-sm btn-info fw-semibold text-dark px-4">
                <i class="fa-solid fa-file-pdf me-2"></i>Download / Print PDF Dossier
            </button>
        </div>
    </div>

    <div class="dossier">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-4 mb-4 border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/salisdev-logo-icon.png') }}" alt="SalisDev" height="58" class="no-print">
                <div>
                    <h1 class="h3 fw-bold text-white mb-1">{{ $cvProfile->full_name ?? 'Salistiao Alfaya Cardoso' }}</h1>
                    <div class="text-info fw-semibold">{{ $cvProfile->headline ?? 'IT Consultant • AI & Software Engineer • Network & Cybersecurity Specialist' }}</div>
                    <div class="small text-secondary">
                        {{ $cvProfile->location ?? 'Becora, Dili, Timor-Leste' }}
                        @if (! empty($cvProfile->years_experience)) • {{ $cvProfile->years_experience }} Experience @endif
                        @if (! empty($cvProfile->countries_experience)) • {{ $cvProfile->countries_experience }} @endif
                    </div>
                </div>
            </div>
            <div class="small text-md-end">
                <div><strong>Web:</strong> {{ $cvProfile->website ?? 'https://salisdev.com' }}</div>
                <div><strong>Phone/WA:</strong> {{ $cvProfile->phone ?? '+670 7874 3386' }}</div>
                @if (! empty($cvProfile->email))
                    <div><strong>Email:</strong> {{ $cvProfile->email }}</div>
                @endif
                <div><strong>GitHub:</strong> salislolucardoso4-source</div>
            </div>
        </div>

        <!-- Executive Summary -->
        <div class="mb-4">
            <div class="section-h">Executive Profile</div>
            <p class="small mb-0">
                {{ $cvProfile->summary ?? ($settings['site_tagline'] ?? 'Architecting Intelligent Mobile Apps, AI Automation & Resilient Networks.') }}
            </p>
        </div>

        <!-- Core Engineering Pillars (Build -> Run -> Secure) -->
        @if (isset($servicePillars) && $servicePillars->isNotEmpty())
        <div class="mb-4">
            <div class="section-h">Core Engineering Pillars (Build • Run • Secure)</div>
            <div class="row g-2 small">
                @foreach ($servicePillars as $pillar)
                    <div class="col-md-4">
                        <div class="cv-item h-100">
                            <span class="badge-cyber mb-2 d-inline-block">{{ $pillar->pillar_tag }}</span>
                            <strong class="text-white d-block mb-1">{{ $pillar->title }}</strong>
                            <div class="text-secondary" style="font-size: 0.78rem;">{{ implode(' • ', array_slice($pillar->capabilities ?? [], 0, 3)) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Work Experience -->
        @if ($experiences->isNotEmpty())
        <div class="mb-4">
            <div class="section-h">Professional Experience</div>
            <div class="d-flex flex-column gap-2">
                @foreach ($experiences as $exp)
                    <div class="cv-item">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 mb-1">
                            <div>
                                <span class="timeline-dot"></span>
                                <strong class="text-white">{{ $exp->title }}</strong>
                                @if ($exp->organization)
                                    <span class="text-info"> — {{ $exp->organization }}</span>
                                @endif
                            </div>
                            <span class="badge-cyber text-nowrap">{{ $exp->period }}</span>
                        </div>
                        @if ($exp->location)
                            <div class="small text-secondary mb-1" style="font-size: 0.75rem;"><i class="fa-solid fa-location-dot me-1"></i>{{ $exp->location }}</div>
                        @endif
                        @if ($exp->description)
                            <p class="small mb-0 text-light">{{ $exp->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Education & Certifications (2-Column) -->
        <div class="row g-4 mb-4">
            @if ($educations->isNotEmpty())
            <div class="col-md-6">
                <div class="section-h">Education & Technical Training</div>
                <div class="d-flex flex-column gap-2">
                    @foreach ($educations as $edu)
                        <div class="cv-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <strong class="text-white small">{{ $edu->title }}</strong>
                                <span class="badge-cyber text-nowrap">{{ $edu->period }}</span>
                            </div>
                            <div class="small text-info">{{ $edu->organization }}</div>
                            @if ($edu->location)
                                <div class="text-secondary" style="font-size: 0.74rem;">{{ $edu->location }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if ($certifications->isNotEmpty())
            <div class="col-md-6">
                <div class="section-h">Certifications & Credentials</div>
                <div class="d-flex flex-column gap-2">
                    @foreach ($certifications as $cert)
                        <div class="cv-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <strong class="text-white small">{{ $cert->title }}</strong>
                                <span class="badge-cyber text-nowrap">{{ $cert->period }}</span>
                            </div>
                            <div class="small text-info">{{ $cert->organization }}</div>
                            @if ($cert->description)
                                <div class="text-secondary" style="font-size: 0.75rem;">{{ $cert->description }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Languages & Publications -->
        <div class="row g-4 mb-4">
            @if (! empty($cvProfile->languages))
            <div class="col-md-6">
                <div class="section-h">Languages</div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($cvProfile->languages as $lang)
                        <span class="badge-cyber"><strong>{{ $lang['name'] ?? '' }}</strong>: {{ $lang['level'] ?? '' }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            @if ($publications->isNotEmpty())
            <div class="col-md-6">
                <div class="section-h">Academic Publications</div>
                @foreach ($publications as $pub)
                    <div class="cv-item mb-2">
                        <strong class="text-white small d-block">{{ $pub->title }}</strong>
                        <div class="small text-info">{{ $pub->organization }} ({{ $pub->period }})</div>
                    </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Selected Enterprise Projects (Live from CMS) -->
        @if ($portfolios->isNotEmpty())
        <div class="mb-4">
            <div class="section-h">Selected Enterprise Projects</div>
            <div class="row g-2">
                @foreach ($portfolios as $p)
                    <div class="col-md-6">
                        <div class="cv-item h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <strong class="text-white small">{{ $p->title }}</strong>
                                <span class="badge-cyber">{{ strtoupper(str_replace('_', ' ', $p->category)) }}</span>
                            </div>
                            <p class="small mb-2 text-secondary" style="font-size: 0.78rem;">{{ $p->summary }}</p>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach (array_slice($p->tech_stack ?? [], 0, 4) as $tech)
                                    <span class="badge-cyber">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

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
