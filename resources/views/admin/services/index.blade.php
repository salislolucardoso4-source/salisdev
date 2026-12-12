@extends('admin.layout')

@section('title', 'Service Pillars (Build • Run • Secure)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-secondary small mb-0">Manage the 3 interconnected core service areas displayed on the homepage.</p>
        <a href="{{ route('admin.services.create') }}" class="btn btn-cyber btn-sm px-3"><i class="fa-solid fa-plus me-1"></i>Add Pillar</a>
    </div>

    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Pillar Tag</th>
                        <th>Title & Capabilities</th>
                        <th>CTA Action</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pillars as $p)
                        <tr>
                            <td class="text-secondary">{{ $p->sort_order }}</td>
                            <td>
                                <span class="badge bg-{{ $p->pillar_tag === 'BUILD' ? 'info text-dark' : ($p->pillar_tag === 'RUN' ? 'primary' : 'success') }} font-mono">
                                    {{ $p->pillar_tag }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold"><i class="{{ $p->icon }} text-info me-2"></i>{{ $p->title }}</div>
                                <div class="small text-secondary">{{ count($p->capabilities ?? []) }} capabilities</div>
                            </td>
                            <td class="small">
                                <span class="badge bg-secondary">{{ $p->cta_action }}</span>
                                <span class="text-secondary">{{ $p->cta_text }}</span>
                            </td>
                            <td>{!! $p->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' !!}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.services.edit', $p) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Delete this service pillar?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No service pillars yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
