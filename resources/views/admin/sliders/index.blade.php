@extends('admin.layout')

@section('title', 'Hero Slider Manager')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <p class="text-secondary small mb-0">Manage Revolution-style Swiper.js hero slides, CTA smart actions, overlay opacity, and ordering.</p>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-cyber btn-sm px-3">
            <i class="fa-solid fa-plus me-1"></i>Add New Slide
        </a>
    </div>

    <div class="admin-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 90px;">Order</th>
                        <th style="width: 120px;">Preview</th>
                        <th>Slide Content</th>
                        <th>Smart Actions</th>
                        <th>Active</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sliders as $slide)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-secondary font-mono">{{ $slide->sort_order }}</span>
                                    <form method="POST" action="{{ route('admin.sliders.move', $slide) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-1" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.sliders.move', $slide) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-1" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                @if ($slide->background_image)
                                    <img src="{{ asset('storage/' . ltrim($slide->background_image, '/')) }}" alt="{{ $slide->title }}" class="rounded-2 border border-info border-opacity-25" style="width: 105px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="rounded-2 d-flex align-items-center justify-content-center font-mono text-info"
                                         style="width: 105px; height: 60px; background: linear-gradient(135deg, #0B0F19, #1E293B); border: 1px solid rgba(6,182,212,0.3); font-size: 0.65rem;">
                                        CYBER GRID
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($slide->badge_text)
                                    <div class="font-mono text-info" style="font-size: 0.68rem;">{{ $slide->badge_text }}</div>
                                @endif
                                <div class="fw-semibold small">{{ \Illuminate\Support\Str::limit($slide->title, 65) }}</div>
                                <div class="small text-secondary">Overlay: {{ $slide->overlay_opacity }}%</div>
                            </td>
                            <td class="small">
                                @if ($slide->primary_btn_text)
                                    <div class="mb-1">
                                        <span class="badge bg-info bg-opacity-25 text-info">{{ $slide->primary_btn_action }}</span>
                                        <span class="text-secondary">{{ $slide->primary_btn_text }}</span>
                                    </div>
                                @endif
                                @if ($slide->secondary_btn_text)
                                    <div>
                                        <span class="badge bg-primary bg-opacity-25 text-primary">{{ $slide->secondary_btn_action }}</span>
                                        <span class="text-secondary">{{ $slide->secondary_btn_text }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input js-slider-toggle" type="checkbox"
                                           data-url="{{ route('admin.sliders.toggle', $slide) }}"
                                           {{ $slide->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.sliders.edit', $slide) }}" class="btn btn-sm btn-outline-info me-1">Edit</a>
                                <form method="POST" action="{{ route('admin.sliders.destroy', $slide) }}" class="d-inline" onsubmit="return confirm('Delete this hero slide?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No hero slides yet. Click "Add New Slide" to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.js-slider-toggle').forEach((el) => {
        el.addEventListener('change', async function () {
            const url = this.dataset.url;
            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) throw new Error('Toggle failed');
            } catch (err) {
                this.checked = !this.checked;
                alert('Failed to update slide status.');
            }
        });
    });
</script>
@endpush
