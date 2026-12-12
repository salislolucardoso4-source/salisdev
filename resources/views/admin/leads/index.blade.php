@extends('admin.layout')

@section('title', 'AI Chat Leads CRM')

@section('content')
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Contact Info</th>
                        <th>Project Scope</th>
                        <th>CRM Pipeline</th>
                        <th>Quick Follow-Up</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        @php
                            $digits = preg_replace('/\D+/', '', $lead->contact_info);
                            $isEmail = filter_var($lead->contact_info, FILTER_VALIDATE_EMAIL);
                        @endphp
                        <tr>
                            <td class="fw-semibold">
                                {{ $lead->visitor_name }}
                                <div class="small text-secondary">{{ $lead->created_at->format('Y-m-d H:i') }}</div>
                            </td>
                            <td class="small text-info">{{ $lead->contact_info }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($lead->project_interest, 75) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.leads.status', $lead) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="width: 145px;">
                                        @foreach (['new' => 'New', 'in_discussion' => 'In Discussion', 'proposal_sent' => 'Proposal Sent', 'contacted' => 'Contacted', 'won' => 'Won', 'closed' => 'Closed'] as $st => $label)
                                            <option value="{{ $st }}" {{ $lead->status === $st ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @if (strlen($digits) >= 7)
                                        <a href="https://wa.me/{{ $digits }}?text={{ urlencode('Hello ' . $lead->visitor_name . ', this is Salistiao from Salisdev following up on your project inquiry.') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success" title="Follow up on WhatsApp">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </a>
                                    @endif
                                    @if ($isEmail)
                                        <a href="mailto:{{ $lead->contact_info }}?subject={{ urlencode('Salisdev Proposal Follow-Up') }}" class="btn btn-sm btn-outline-info" title="Send Email">
                                            <i class="fa-solid fa-envelope"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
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
        <div class="mt-3">{{ $leads->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
