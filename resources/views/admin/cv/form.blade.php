@extends('admin.layout')

@section('title', $entry->exists ? 'Edit CV Entry' : 'Add CV Entry')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ $entry->exists ? route('admin.cv.update', $entry) : route('admin.cv.store') }}">
            @csrf
            @if ($entry->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small">CV Section *</label>
                    <select name="section_type" required class="form-select">
                        @foreach (\App\Models\CvEntry::SECTIONS as $key => $label)
                            <option value="{{ $key }}" {{ old('section_type', $entry->section_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Role / Degree / Certificate Title *</label>
                    <input type="text" name="title" value="{{ old('title', $entry->title) }}" required class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $entry->sort_order ?? 0) }}" min="0" class="form-control">
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Organization / Institution</label>
                    <input type="text" name="organization" value="{{ old('organization', $entry->organization) }}" class="form-control" placeholder="e.g. UN-IOM / Binus University">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Period</label>
                    <input type="text" name="period" value="{{ old('period', $entry->period) }}" class="form-control" placeholder="e.g. 2022 – Present">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Location</label>
                    <input type="text" name="location" value="{{ old('location', $entry->location) }}" class="form-control" placeholder="Dili, Timor-Leste">
                </div>
                <div class="col-12">
                    <label class="form-label small">Responsibilities / Description</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $entry->description) }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $entry->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_active">Active (Show on /cv)</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save CV Entry</button>
                <a href="{{ route('admin.cv.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
