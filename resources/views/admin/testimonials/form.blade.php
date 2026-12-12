@extends('admin.layout')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
            @csrf
            @if ($testimonial->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small">Client Name</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Role / Title</label>
                    <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" required class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Organization</label>
                    <input type="text" name="organization" value="{{ old('organization', $testimonial->organization) }}" required class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Project Tag</label>
                    <input type="text" name="project_tag" value="{{ old('project_tag', $testimonial->project_tag) }}" class="form-control" placeholder="Mobile Super App / Network Audit">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Rating (1-5)</label>
                    <input type="number" name="rating" value="{{ old('rating', $testimonial->rating ?? 5) }}" min="1" max="5" required class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" min="0" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label small">Endorsement Quote</label>
                    <textarea name="quote" rows="4" required class="form-control">{{ old('quote', $testimonial->quote) }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_active">Active (Visible on homepage)</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Testimonial</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
