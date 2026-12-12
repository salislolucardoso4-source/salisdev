@extends('admin.layout')

@section('title', 'Blog Categories (By Services)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-secondary small mb-0">Manage blog categories mapped to Salisdev core services.</p>
        <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-cyber btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i>Add Category
        </a>
    </div>

    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Category Name</th>
                        <th>Service Key</th>
                        <th>Articles</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $cat)
                        <tr>
                            <td class="text-secondary">{{ $cat->sort_order }}</td>
                            <td class="fw-semibold">
                                <i class="{{ $cat->icon }} text-info me-2"></i>{{ $cat->name }}
                            </td>
                            <td><span class="badge bg-info bg-opacity-25 text-info">{{ $cat->service_key }}</span></td>
                            <td><span class="badge bg-secondary">{{ $cat->posts_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.blog-categories.edit', $cat) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.blog-categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm('Delete this category and its articles?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
