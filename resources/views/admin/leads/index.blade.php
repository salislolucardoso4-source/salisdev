@extends('admin.layout')

@section('title', 'Captured AI Chat Leads')

@section('content')
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Contact Info</th>
                        <th>Project Interest</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        <tr>
                            <td class="fw-semibold">{{ $lead->visitor_name }}</td>
                            <td class="small text-info">{{ $lead->contact_info }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($lead->project_interest, 75) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.leads.status', $lead) }}" class="d-flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm bg-dark border-secondary text-white" style="width: 120px;">
                                        @foreach (['new', 'contacted', 'closed'] as $st)
                                            <option value="{{ $st }}" {{ $lead->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="small text-secondary">{{ $lead->created_at->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('Delete this lead?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No AI chat leads captured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $leads->links() }}</div>
    </div>
@endsection
