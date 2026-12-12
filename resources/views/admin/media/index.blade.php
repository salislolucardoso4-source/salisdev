@extends('admin.layout')

@section('title', 'Centralized Media Library')

@section('content')
    <div class="admin-card p-4 mb-4">
        <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-5">
                <label class="form-label small">Upload Image (cPanel <code>public/storage</code>)</label>
                <input type="file" name="file" accept="image/*" required class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Folder</label>
                <select name="folder" class="form-select">
                    <option value="media">media/</option>
                    <option value="portfolios">portfolios/</option>
                    <option value="blog">blog/</option>
                    <option value="partners">partners/</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-cyber w-100"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Asset</button>
            </div>
        </form>
    </div>

    <div class="row g-3">
        @forelse ($files as $file)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="admin-card p-2 h-100 d-flex flex-column">
                    <img src="{{ $file['url'] }}" alt="{{ $file['path'] }}" loading="lazy" class="rounded-2 mb-2 w-100" style="height: 130px; object-fit: cover;">
                    <div class="small text-truncate font-mono mb-1" title="{{ $file['path'] }}">{{ $file['path'] }}</div>
                    <div class="small text-secondary mb-2">{{ $file['size'] }} KB</div>
                    <div class="mt-auto d-flex gap-1">
                        <a href="{{ $file['url'] }}" target="_blank" class="btn btn-sm btn-outline-info flex-grow-1">Open</a>
                        <form method="POST" action="{{ route('admin.media.delete') }}" onsubmit="return confirm('Delete this file?')">
                            @csrf @method('DELETE')
                            <input type="hidden" name="path" value="{{ $file['path'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="admin-card p-5 text-center text-secondary">No uploaded media files yet.</div></div>
        @endforelse
    </div>
@endsection
