@extends('admin.layout')

@section('title', $partner->exists ? 'Edit Partner' : 'Add Partner')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($partner->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small">Partner / Institution Name</label>
                    <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Category / Sector</label>
                    <input type="text" name="category" value="{{ old('category', $partner->category) }}" class="form-control" placeholder="e.g. Government / Cloud Partner">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Website URL (Optional)</label>
                    <input type="url" name="website_url" value="{{ old('website_url', $partner->website_url) }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $partner->sort_order ?? 0) }}" min="0" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Logo Image (Optional)</label>
                    <input type="file" name="logo" accept="image/*" class="form-control">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $partner->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_active">Active (Visible on homepage)</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Partner</button>
                <a href="{{ route('admin.partners.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
