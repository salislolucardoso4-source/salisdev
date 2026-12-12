@extends('admin.layout')

@section('title', 'AI Chatbot Conversation Logs')

@section('content')
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Time</th><th>Topic</th><th>Mode</th><th>Visitor Prompt</th><th>AI Reply Preview</th></tr></thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="small text-secondary text-nowrap">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                            <td><span class="badge bg-info bg-opacity-25 text-info">{{ $log->detected_topic }}</span></td>
                            <td><span class="badge bg-{{ $log->mode === 'live' ? 'success' : 'secondary' }}">{{ $log->mode }}</span></td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($log->visitor_message, 80) }}</td>
                            <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($log->ai_reply, 110) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No AI conversations logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
