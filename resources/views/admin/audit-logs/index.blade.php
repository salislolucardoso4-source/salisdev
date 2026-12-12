@extends('admin.layout')

@section('title', 'Security & Admin Activity Audit Log')

@section('content')
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Timestamp</th><th>Admin User</th><th>Action</th><th>Subject</th><th>IP Address</th></tr></thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="small text-secondary text-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="small fw-semibold">{{ $log->user?->name ?? 'System' }}</td>
                            <td><span class="badge bg-info bg-opacity-25 text-info font-mono">{{ $log->action }}</span></td>
                            <td class="small text-secondary">{{ $log->subject_type ? $log->subject_type . ' #' . $log->subject_id : '-' }}</td>
                            <td class="small font-mono text-secondary">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No audit events recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
