@extends('admin.layout')

@section('title', $item->exists ? 'Edit AI Knowledge' : 'New AI Knowledge')

@section('content')
    <div class="admin-card p-4">
        <form method="POST" action="{{ $item->exists ? route('admin.knowledge.update', $item) : route('admin.knowledge.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label small">Topic</label>
                <input type="text" name="topic" value="{{ old('topic', $item->topic) }}" required class="form-control bg-dark border-secondary text-white" placeholder="e.g. Pricing Guidelines & Turnaround Time">
            </div>

            <div class="mb-3">
                <label class="form-label small">Knowledge Content (Injected into Gemini System Prompt)</label>
                <textarea name="content" rows="7" required class="form-control bg-dark border-secondary text-white">{{ old('content', $item->content) }}</textarea>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                <label class="form-check-label small" for="is_active">Active (include in live AI context)</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-cyber px-4">Save Entry</button>
                <a href="{{ route('admin.knowledge.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
