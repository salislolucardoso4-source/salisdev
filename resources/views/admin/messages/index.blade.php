@extends('admin.layout')

@section('title', 'Contact Form Messages')

@section('content')
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Subject & Message</th>
                        <th>State</th>
                        <th>Received</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $msg)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $msg->name }}</div>
                                <div class="small text-info">{{ $msg->email }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $msg->subject }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($msg->message, 90) }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $msg->is_read ? 'secondary' : 'warning text-dark' }}">
                                    {{ $msg->is_read ? 'Read' : 'Unread' }}
                                </span>
                            </td>
                            <td class="small text-secondary">{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.messages.toggle', $msg) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-info me-1">{{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="d-inline" onsubmit="return confirm('Delete this message?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No contact messages yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $messages->links() }}</div>
    </div>
@endsection
