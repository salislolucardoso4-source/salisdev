@extends('admin.layout')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1">Total Portfolios</div>
                <div class="fs-2 fw-bold text-info">{{ $stats['portfolios'] }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1">Active AI Knowledge</div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['knowledge_active'] }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1">New AI Chat Leads</div>
                <div class="fs-2 fw-bold text-success">{{ $stats['leads_new'] }} <span class="fs-6 text-secondary">/ {{ $stats['leads_total'] }}</span></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card p-4">
                <div class="small text-secondary mb-1">Unread Contact Messages</div>
                <div class="fs-2 fw-bold text-warning">{{ $stats['messages_unread'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Recent AI Chat Leads</h2>
                    <a href="{{ route('admin.leads.index') }}" class="small text-info text-decoration-none">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Visitor</th><th>Contact</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recentLeads as $lead)
                                <tr>
                                    <td>{{ $lead->visitor_name }}</td>
                                    <td class="small text-info">{{ $lead->contact_info }}</td>
                                    <td><span class="badge bg-{{ $lead->status === 'new' ? 'success' : ($lead->status === 'contacted' ? 'info' : 'secondary') }}">{{ $lead->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-secondary text-center py-3">No leads captured yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Recent Contact Messages</h2>
                    <a href="{{ route('admin.messages.index') }}" class="small text-info text-decoration-none">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Name</th><th>Subject</th><th>State</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMessages as $msg)
                                <tr>
                                    <td>{{ $msg->name }}</td>
                                    <td class="small">{{ \Illuminate\Support\Str::limit($msg->subject, 36) }}</td>
                                    <td><span class="badge bg-{{ $msg->is_read ? 'secondary' : 'warning text-dark' }}">{{ $msg->is_read ? 'Read' : 'Unread' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-secondary text-center py-3">No contact messages yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
