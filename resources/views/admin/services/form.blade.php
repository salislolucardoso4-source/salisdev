@extends('admin.layout')

@section('title', $pillar->exists ? 'Edit Service Pillar' : 'Create Service Pillar')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ $pillar->exists ? route('admin.services.update', $pillar) : route('admin.services.store') }}">
            @csrf
            @if ($pillar->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small">Pillar Tag</label>
                    <select name="pillar_tag" required class="form-select">
                        @foreach (['BUILD', 'RUN', 'SECURE'] as $tag)
                            <option value="{{ $tag }}" {{ old('pillar_tag', $pillar->pillar_tag) === $tag ? 'selected' : '' }}>{{ $tag }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $pillar->title) }}" required class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $pillar->sort_order ?? 0) }}" min="0" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label small">Role in Ecosystem (Subtitle)</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $pillar->subtitle) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">FontAwesome Icon</label>
                    <input type="text" name="icon" value="{{ old('icon', $pillar->icon) }}" required class="form-control" placeholder="fa-solid fa-cubes">
                </div>
                <div class="col-12">
                    <label class="form-label small">Description *</label>
                    <textarea name="description" rows="3" required class="form-control">{{ old('description', $pillar->description) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Key Capabilities (one per line)</label>
                    <textarea name="capabilities_lines" rows="4" class="form-control font-mono small">{{ old('capabilities_lines', is_array($pillar->capabilities) ? implode("\n", $pillar->capabilities) : '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">CTA Button Text</label>
                    <input type="text" name="cta_text" value="{{ old('cta_text', $pillar->cta_text) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">CTA Action</label>
                    <select name="cta_action" class="form-select">
                        <option value="filter_portfolio" {{ old('cta_action', $pillar->cta_action) === 'filter_portfolio' ? 'selected' : '' }}>Filter Portfolio</option>
                        <option value="open_ai" {{ old('cta_action', $pillar->cta_action) === 'open_ai' ? 'selected' : '' }}>Open Salisdev AI</option>
                        <option value="link" {{ old('cta_action', $pillar->cta_action) === 'link' ? 'selected' : '' }}>Navigate / Anchor URL</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">CTA Param (category / AI prompt / URL)</label>
                    <input type="text" name="cta_param" value="{{ old('cta_param', $pillar->cta_param) }}" class="form-control">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $pillar->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_active">Active</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Pillar</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
