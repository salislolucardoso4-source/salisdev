@extends('admin.layout')

@section('title', 'Blog Articles')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-secondary small mb-0">Write and publish technical articles organized by Salisdev service categories.</p>
        <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-cyber btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i>New Article
        </a>
    </div>

    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Service Category</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $post->title }}</div>
                                <div class="small text-secondary">{{ optional($post->published_at ?? $post->created_at)->format('Y-m-d') }} • {{ $post->read_time_minutes }} min</div>
                            </td>
                            <td><span class="badge bg-info bg-opacity-25 text-info">{{ $post->category->name ?? '-' }}</span></td>
                            <td>{!! $post->is_published ? '<span class="badge bg-success">Published</span>' : '<span class="badge bg-secondary">Draft</span>' !!}</td>
                            <td class="small text-secondary">{{ number_format($post->views) }}</td>
                            <td class="text-end">
                                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-1">View</a>
                                <a href="{{ route('admin.blog-posts.edit', $post) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" class="d-inline" onsubmit="return confirm('Delete this article?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No blog articles yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $posts->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
