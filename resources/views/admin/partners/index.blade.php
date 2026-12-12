@extends('admin.layout')

@section('title', 'Clients & Strategic Partners')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-secondary small mb-0">Manage partner logos and institutions shown on the homepage and CV dossier.</p>
        <a href="{{ route('admin.partners.create') }}" class="btn btn-cyber btn-sm px-3"><i class="fa-solid fa-plus me-1"></i>Add Partner</a>
    </div>
    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Order</th><th>Name</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($partners as $p)
                        <tr>
                            <td class="text-secondary">{{ $p->sort_order }}</td>
                            <td class="fw-semibold">{{ $p->name }}</td>
                            <td class="small text-secondary">{{ $p->category }}</td>
                            <td>{!! $p->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' !!}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.partners.edit', $p) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.partners.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Delete this partner?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No partners yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
