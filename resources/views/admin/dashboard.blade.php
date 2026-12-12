@extends('admin.layout')

@section('title', 'Executive Overview & Analytics')

@section('content')
    <!-- Executive KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1"><i class="fa-solid fa-layer-group text-info me-1"></i>Portfolios & Articles</div>
                <div class="fs-2 fw-bold text-info">{{ $stats['portfolios'] }} <span class="fs-6 text-secondary">/ {{ $stats['blog_posts'] }} blog</span></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1"><i class="fa-solid fa-robot text-primary me-1"></i>AI Chats (Today / 30d)</div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['chats_today'] }} <span class="fs-6 text-secondary">/ {{ $stats['chats_month'] }}</span></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1"><i class="fa-solid fa-user-plus text-success me-1"></i>Captured Leads (New / Total)</div>
                <div class="fs-2 fw-bold text-success">{{ $stats['leads_new'] }} <span class="fs-6 text-secondary">/ {{ $stats['leads_total'] }}</span></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1"><i class="fa-solid fa-envelope text-warning me-1"></i>Unread Inquiries</div>
                <div class="fs-2 fw-bold text-warning">{{ $stats['messages_unread'] }}</div>
            </div>
        </div>
    </div>

    <!-- Interactive Chart.js Analytics -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">7-Day AI Conversations & Client Inquiries</h2>
                    <a href="{{ route('admin.chat-logs.index') }}" class="small text-info text-decoration-none">View Chat Logs</a>
                </div>
                <div style="height: 250px;">
                    <canvas id="activityTrendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Chatbot Topic Trends</h2>
                <div style="height: 250px;">
                    <canvas id="topicBreakdownChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Most Viewed Case Studies</h2>
                    <a href="{{ route('admin.portfolios.index') }}" class="small text-info text-decoration-none">Manage</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Project</th><th class="text-end">Views</th></tr></thead>
                        <tbody>
                            @foreach ($topPortfolios as $tp)
                                <tr>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($tp->title, 32) }}</td>
                                    <td class="text-end font-mono small text-info">{{ number_format($tp->views) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Recent AI Chat Leads</h2>
                    <a href="{{ route('admin.leads.index') }}" class="small text-info text-decoration-none">CRM</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Visitor</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($recentLeads as $lead)
                                <tr>
                                    <td>
                                        <div class="small fw-semibold">{{ $lead->visitor_name }}</div>
                                        <div class="text-info" style="font-size: 0.72rem;">{{ $lead->contact_info }}</div>
                                    </td>
                                    <td><span class="badge bg-info bg-opacity-25 text-info">{{ $lead->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-secondary text-center py-3 small">No leads captured yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Recent Contact Messages</h2>
                    <a href="{{ route('admin.messages.index') }}" class="small text-info text-decoration-none">Inbox</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Name</th><th>State</th></tr></thead>
                        <tbody>
                            @forelse ($recentMessages as $msg)
                                <tr>
                                    <td>
                                        <div class="small fw-semibold">{{ $msg->name }}</div>
                                        <div class="text-secondary" style="font-size: 0.72rem;">{{ \Illuminate\Support\Str::limit($msg->subject, 28) }}</div>
                                    </td>
                                    <td><span class="badge bg-{{ $msg->is_read ? 'secondary' : 'warning text-dark' }}">{{ $msg->is_read ? 'Read' : 'New' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-secondary text-center py-3 small">No messages yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('activityTrendChart'), {
        type: 'line',
        data: {
            labels: @json($trendLabels),
            datasets: [
                {
                    label: 'AI Conversations',
                    data: @json($chatTrend),
                    borderColor: '#06B6D4',
                    backgroundColor: 'rgba(6, 182, 212, 0.16)',
                    fill: true,
                    tension: 0.35
                },
                {
                    label: 'Client Leads & Inquiries',
                    data: @json($inquiryTrend),
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.12)',
                    fill: true,
                    tension: 0.35
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('topicBreakdownChart'), {
        type: 'doughnut',
        data: {
            labels: @json($topicLabels),
            datasets: [{
                data: @json($topicCounts),
                backgroundColor: ['#06B6D4', '#3B82F6', '#10B981', '#F59E0B', '#8B5CF6'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endpush
