@extends('admin.layout')

@section('title', $portfolio->exists ? 'Edit Portfolio' : 'Create Portfolio')

@section('content')
    <div class="admin-card p-4">
        <form method="POST"
              action="{{ $portfolio->exists ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($portfolio->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small">Project Title</label>
                    <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Category</label>
                    <select name="category" required class="form-select bg-dark border-secondary text-white">
                        @foreach (['mobile' => 'Mobile Apps', 'ai' => 'AI Solutions', 'network_security' => 'Network & Security', 'web' => 'Enterprise Web'] as $val => $label)
                            <option value="{{ $val }}" {{ old('category', $portfolio->category) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small">Summary</label>
                    <textarea name="summary" rows="2" required class="form-control bg-dark border-secondary text-white">{{ old('summary', $portfolio->summary) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">The Challenge</label>
                    <textarea name="challenge" rows="4" required class="form-control bg-dark border-secondary text-white">{{ old('challenge', $portfolio->challenge) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">System / Network Architecture Solution</label>
                    <textarea name="solution" rows="4" required class="form-control bg-dark border-secondary text-white">{{ old('solution', $portfolio->solution) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Tech Stack (comma-separated)</label>
                    <input type="text" name="tech_stack_csv" value="{{ old('tech_stack_csv', is_array($portfolio->tech_stack) ? implode(', ', $portfolio->tech_stack) : '') }}" class="form-control bg-dark border-secondary text-white" placeholder="Flutter, Laravel, MySQL, MikroTik">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $portfolio->sort_order ?? 0) }}" min="0" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="is_featured">Featured Project</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label small d-block">Ecosystem Pillars (Build • Run • Secure)</label>
                    @php $selectedPillars = old('pillars', is_array($portfolio->pillars) ? $portfolio->pillars : []); @endphp
                    <div class="d-flex flex-wrap gap-3">
                        @foreach (['BUILD' => 'BUILD (AI Software)', 'RUN' => 'RUN (Automation & Network)', 'SECURE' => 'SECURE (Cybersecurity)'] as $pKey => $pLabel)
                            <div class="form-check">
                                <input type="checkbox" name="pillars[]" value="{{ $pKey }}" id="pillar_{{ $pKey }}" class="form-check-input" {{ in_array($pKey, $selectedPillars, true) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="pillar_{{ $pKey }}">{{ $pLabel }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Live Demo URL</label>
                    <input type="url" name="live_url" value="{{ old('live_url', $portfolio->live_url) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">GitHub URL</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $portfolio->github_url) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Thumbnail Image (Optional)</label>
                    <input type="file" name="thumbnail" accept="image/*" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Impact Metrics (one per line: <code>Label: Value</code>)</label>
                    @php
                        $metricsText = '';
                        if (is_array($portfolio->impact_metrics)) {
                            $metricsText = collect($portfolio->impact_metrics)->map(fn ($m) => ($m['label'] ?? '') . ': ' . ($m['value'] ?? ''))->implode("\n");
                        }
                    @endphp
                    <textarea name="impact_metrics_lines" rows="3" class="form-control bg-dark border-secondary text-white font-mono small" placeholder="API Uptime: 99.95%&#10;Latency: < 250ms&#10;Security Grade: A+">{{ old('impact_metrics_lines', $metricsText) }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Architecture Diagram (Optional)</label>
                    <input type="file" name="architecture_diagram" accept="image/*" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Gallery Screenshots (Multiple)</label>
                    <input type="file" name="gallery[]" multiple accept="image/*" class="form-control bg-dark border-secondary text-white">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Project</button>
                <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
