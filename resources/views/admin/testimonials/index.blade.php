@extends('admin.layout')

@section('title', 'Verified Testimonials')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-secondary small mb-0">Manage client and partner endorsements displayed on the homepage.</p>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-cyber btn-sm px-3"><i class="fa-solid fa-plus me-1"></i>Add Testimonial</a>
    </div>
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Client</th><th>Organization</th><th>Project Tag</th><th>Rating</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($testimonials as $t)
                        <tr>
                            <td class="fw-semibold">{{ $t->client_name }}<div class="small text-secondary">{{ $t->role }}</div></td>
                            <td class="small">{{ $t->organization }}</td>
                            <td><span class="badge bg-info bg-opacity-25 text-info">{{ $t->project_tag }}</span></td>
                            <td class="text-warning small">{{ str_repeat('★', $t->rating) }}</td>
                            <td>{!! $t->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' !!}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No testimonials yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
