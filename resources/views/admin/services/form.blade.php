@extends('admin.layout')

@section('title', $pillar->exists ? 'Edit Service Pillar' : 'Create Service Pillar')

@section('content')
    @php
        $tr = is_array($pillar->translations) ? $pillar->translations : [];
    @endphp
    <div class="admin-card p-4">
        <form method="POST" action="{{ $pillar->exists ? route('admin.services.update', $pillar) : route('admin.services.store') }}">
            @csrf
            @if ($pillar->exists) @method('PUT') @endif

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label small">Pillar Tag</label>
                    <select name="pillar_tag" required class="form-select">
                        @foreach (['BUILD', 'RUN', 'SECURE'] as $tag)
                            <option value="{{ $tag }}" {{ old('pillar_tag', $pillar->pillar_tag) === $tag ? 'selected' : '' }}>{{ $tag }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $pillar->sort_order ?? 0) }}" min="0" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">FontAwesome Icon</label>
                    <input type="text" name="icon" value="{{ old('icon', $pillar->icon) }}" required class="form-control" placeholder="fa-solid fa-cubes">
                </div>
            </div>

            <!-- 4-Language Tabbed Content Editor -->
            <div class="mb-4">
                <ul class="nav nav-tabs border-secondary border-opacity-50 mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active small fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-en" type="button" role="tab">EN — English (Default)</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link small fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-tet" type="button" role="tab">TET — Tetum</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link small fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-pt" type="button" role="tab">PT — Português</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link small fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-id" type="button" role="tab">ID — Indonesia</button>
                    </li>
                </ul>

                <div class="tab-content p-3 rounded-3" style="background: rgba(6, 182, 212, 0.04); border: 1px solid rgba(6, 182, 212, 0.2);">
                    <!-- EN Tab -->
                    <div class="tab-pane fade show active" id="tab-en" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label small">Title (English) *</label>
                                <input type="text" name="title" value="{{ old('title', $pillar->title) }}" required class="form-control">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small">Subtitle / Role (English)</label>
                                <input type="text" name="subtitle" value="{{ old('subtitle', $pillar->subtitle) }}" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Description (English) *</label>
                                <textarea name="description" rows="3" required class="form-control">{{ old('description', $pillar->description) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">CTA Button Text (English)</label>
                                <input type="text" name="cta_text" value="{{ old('cta_text', $pillar->cta_text) }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- TET / PT / ID Tabs -->
                    @foreach (['tet' => 'Tetum', 'pt' => 'Português', 'id' => 'Bahasa Indonesia'] as $loc => $locName)
                        <div class="tab-pane fade" id="tab-{{ $loc }}" role="tabpanel">
                            <div class="small text-secondary mb-3">Optional — leave blank to automatically fall back to English.</div>
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label small">Title ({{ $locName }})</label>
                                    <input type="text" name="translations[{{ $loc }}][title]" value="{{ old("translations.{$loc}.title", data_get($tr, "{$loc}.title")) }}" class="form-control">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small">Subtitle / Role ({{ $locName }})</label>
                                    <input type="text" name="translations[{{ $loc }}][subtitle]" value="{{ old("translations.{$loc}.subtitle", data_get($tr, "{$loc}.subtitle")) }}" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small">Description ({{ $locName }})</label>
                                    <textarea name="translations[{{ $loc }}][description]" rows="3" class="form-control">{{ old("translations.{$loc}.description", data_get($tr, "{$loc}.description")) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">CTA Button Text ({{ $locName }})</label>
                                    <input type="text" name="translations[{{ $loc }}][cta_text]" value="{{ old("translations.{$loc}.cta_text", data_get($tr, "{$loc}.cta_text")) }}" class="form-control">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label small">Key Capabilities (one per line)</label>
                    <textarea name="capabilities_lines" rows="4" class="form-control font-mono small">{{ old('capabilities_lines', is_array($pillar->capabilities) ? implode("\n", $pillar->capabilities) : '') }}</textarea>
                </div>
                <div class="col-md-5">
                    <label class="form-label small">CTA Action</label>
                    <select name="cta_action" class="form-select">
                        <option value="filter_portfolio" {{ old('cta_action', $pillar->cta_action) === 'filter_portfolio' ? 'selected' : '' }}>Filter Portfolio</option>
                        <option value="open_ai" {{ old('cta_action', $pillar->cta_action) === 'open_ai' ? 'selected' : '' }}>Open Salisdev AI</option>
                        <option value="link" {{ old('cta_action', $pillar->cta_action) === 'link' ? 'selected' : '' }}>Navigate / Anchor URL</option>
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label small">CTA Param (category key / AI prompt / URL)</label>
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
