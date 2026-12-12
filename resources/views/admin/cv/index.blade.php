@extends('admin.layout')

@section('title', 'CV & Resume Dossier Manager')

@section('content')
    <!-- CV Profile Header Editor -->
    <div class="admin-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold text-info mb-0"><i class="fa-solid fa-id-card me-2"></i>CV Profile Header & Summary</h2>
            <a href="{{ route('cv') }}" target="_blank" class="btn btn-sm btn-outline-info">
                <i class="fa-solid fa-file-pdf me-1"></i>Preview Live /cv
            </a>
        </div>

        <form method="POST" action="{{ route('admin.cv.profile.update') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="form-control form-control-sm">
                </div>
                <div class="col-md-8">
                    <label class="form-label small">Professional Headline *</label>
                    <input type="text" name="headline" value="{{ old('headline', $profile->headline) }}" required class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Location</label>
                    <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Phone / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Website</label>
                    <input type="url" name="website" value="{{ old('website', $profile->website) }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Years Experience</label>
                    <input type="text" name="years_experience" value="{{ old('years_experience', $profile->years_experience) }}" class="form-control form-control-sm" placeholder="12+ Years">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Countries Experience</label>
                    <input type="text" name="countries_experience" value="{{ old('countries_experience', $profile->countries_experience) }}" class="form-control form-control-sm" placeholder="Timor-Leste & Indonesia">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Languages (one per line: <code>Language: Level</code>)</label>
                    @php
                        $langLines = is_array($profile->languages)
                            ? collect($profile->languages)->map(fn ($l) => ($l['name'] ?? '') . ': ' . ($l['level'] ?? ''))->implode("\n")
                            : '';
                    @endphp
                    <textarea name="languages_lines" rows="3" class="form-control form-control-sm font-mono">{{ old('languages_lines', $langLines) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small">Executive Summary</label>
                    <textarea name="summary" rows="3" class="form-control form-control-sm">{{ old('summary', $profile->summary) }}</textarea>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-cyber btn-sm px-4"><i class="fa-solid fa-floppy-disk me-1"></i>Save CV Profile</button>
            </div>
        </form>
    </div>

    <!-- CV Entries CRUD Table -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div class="d-flex flex-wrap gap-1">
            <a href="{{ route('admin.cv.index') }}" class="btn btn-sm {{ ! $sectionFilter ? 'btn-cyber' : 'btn-outline-secondary' }}">All ({{ $entries->count() }})</a>
            @foreach (\App\Models\CvEntry::SECTIONS as $secKey => $secLabel)
                <a href="{{ route('admin.cv.index', ['section' => $secKey]) }}"
                   class="btn btn-sm {{ $sectionFilter === $secKey ? 'btn-cyber' : 'btn-outline-secondary' }}">
                    {{ $secLabel }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('admin.cv.create', $sectionFilter ? ['section' => $sectionFilter] : []) }}" class="btn btn-cyber btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i>Add CV Entry
        </a>
    </div>

    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Section</th>
                        <th>Title & Organization</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $item)
                        <tr>
                            <td class="text-secondary small">{{ $item->sort_order }}</td>
                            <td><span class="badge bg-info bg-opacity-25 text-info font-mono">{{ strtoupper($item->section_type) }}</span></td>
                            <td>
                                <div class="fw-semibold small">{{ $item->title }}</div>
                                <div class="small text-secondary">{{ $item->organization }} @if($item->location) • {{ $item->location }} @endif</div>
                            </td>
                            <td class="small font-mono text-nowrap">{{ $item->period }}</td>
                            <td>{!! $item->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' !!}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.cv.edit', $item) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.cv.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this CV entry?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No CV entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
