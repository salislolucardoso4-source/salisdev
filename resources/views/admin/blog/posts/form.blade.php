@extends('admin.layout')

@section('title', $post->exists ? 'Edit Blog Article' : 'New Blog Article')

@section('content')
    <div class="admin-card p-4">
        <form method="POST"
              action="{{ $post->exists ? route('admin.blog-posts.update', $post) : route('admin.blog-posts.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($post->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small">Article Title</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Service Category</label>
                    <select name="blog_category_id" required class="form-select bg-dark border-secondary text-white">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (int) old('blog_category_id', $post->blog_category_id) === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small">Short Excerpt</label>
                    <textarea name="excerpt" rows="2" required class="form-control bg-dark border-secondary text-white">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Article Content (Markdown Supported)</label>
                    <textarea name="content" rows="10" required class="form-control bg-dark border-secondary text-white font-mono small">{{ old('content', $post->content) }}</textarea>
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Tags (comma-separated)</label>
                    <input type="text" name="tags_csv" value="{{ old('tags_csv', is_array($post->tags) ? implode(', ', $post->tags) : '') }}" class="form-control bg-dark border-secondary text-white" placeholder="Flutter, Gemini API, MikroTik">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Read Time (minutes)</label>
                    <input type="number" name="read_time_minutes" value="{{ old('read_time_minutes', $post->read_time_minutes ?? 5) }}" min="1" max="60" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Cover Image (Optional)</label>
                    <input type="file" name="cover_image" accept="image/*" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_published">Publish immediately</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Article</button>
                <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
