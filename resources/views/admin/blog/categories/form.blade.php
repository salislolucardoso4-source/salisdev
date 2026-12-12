@extends('admin.layout')

@section('title', $category->exists ? 'Edit Blog Category' : 'Create Blog Category')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ $category->exists ? route('admin.blog-categories.update', $category) : route('admin.blog-categories.store') }}">
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small">Category Name</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="form-control bg-dark border-secondary text-white" placeholder="e.g. Artificial Intelligence">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Linked Service</label>
                    <select name="service_key" required class="form-select bg-dark border-secondary text-white">
                        @foreach (['mobile' => 'Android & iOS Development', 'ai' => 'Artificial Intelligence', 'network' => 'Network Engineering', 'cybersecurity' => 'Cybersecurity & Cloud', 'web' => 'Enterprise Web Systems'] as $key => $label)
                            <option value="{{ $key }}" {{ old('service_key', $category->service_key) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">FontAwesome Icon Class</label>
                    <input type="text" name="icon" value="{{ old('icon', $category->icon ?? 'fa-solid fa-code') }}" required class="form-control bg-dark border-secondary text-white" placeholder="fa-solid fa-brain">
                </div>
                <div class="col-12">
                    <label class="form-label small">Description</label>
                    <textarea name="description" rows="3" class="form-control bg-dark border-secondary text-white">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Category</button>
                <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
