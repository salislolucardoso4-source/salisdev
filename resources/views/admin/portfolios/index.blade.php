@extends('admin.layout')

@section('title', 'Portfolio Projects')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-secondary small mb-0">Manage projects shown on the public portfolio and injected into Gemini AI context.</p>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-cyber btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i>Add Project
        </a>
    </div>

    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Featured</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($portfolios as $p)
                        <tr>
                            <td class="text-secondary">{{ $p->sort_order }}</td>
                            <td class="fw-semibold">{{ $p->title }}</td>
                            <td><span class="badge bg-info bg-opacity-25 text-info">{{ $p->category }}</span></td>
                            <td>{!! $p->is_featured ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' !!}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.portfolios.edit', $p) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.portfolios.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Delete this project?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No portfolio items yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
