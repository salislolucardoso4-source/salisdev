@php
    $initialBg = $slider->background_image ? asset('storage/' . ltrim($slider->background_image, '/')) : '';
@endphp

<div class="row g-4" id="sliderFormRoot">
    <!-- Form Column -->
    <div class="col-lg-7">
        <div class="admin-card p-4">
            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if ($method === 'PUT') @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small">Badge Text (Eyebrow)</label>
                        <input type="text" name="badge_text" id="in_badge" value="{{ old('badge_text', $slider->badge_text) }}" class="form-control" placeholder="e.g. MOBILE ECOSYSTEMS">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order ?? 0) }}" min="0" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label small">Hero Headline (Title) *</label>
                        <input type="text" name="title" id="in_title" value="{{ old('title', $slider->title) }}" required class="form-control" placeholder="Architecting Intelligent Mobile Apps...">
                    </div>

                    <div class="col-12">
                        <label class="form-label small">Subheadline</label>
                        <textarea name="subtitle" id="in_subtitle" rows="2" class="form-control">{{ old('subtitle', $slider->subtitle) }}</textarea>
                    </div>

                    <div class="col-md-7">
                        <label class="form-label small">Background Image (jpg, png, webp, max 4MB)</label>
                        <input type="file" name="background_image" id="in_bg" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                        @if ($slider->background_image)
                            <div class="form-check mt-2">
                                <input type="checkbox" name="remove_background_image" value="1" id="rm_bg" class="form-check-input">
                                <label class="form-check-label small text-danger" for="rm_bg">Remove current background image</label>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small">Overlay Opacity (<span id="lbl_opacity">{{ old('overlay_opacity', $slider->overlay_opacity ?? 75) }}</span>%)</label>
                        <input type="range" name="overlay_opacity" id="in_opacity" min="0" max="100" value="{{ old('overlay_opacity', $slider->overlay_opacity ?? 75) }}" class="form-range mt-2">
                    </div>

                    <!-- Primary CTA Smart Action -->
                    <div class="col-12 pt-3 border-top border-secondary border-opacity-25">
                        <h3 class="h6 text-info mb-2"><i class="fa-solid fa-bolt me-1"></i>Primary CTA Button</h3>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Button Text</label>
                        <input type="text" name="primary_btn_text" id="in_p_text" value="{{ old('primary_btn_text', $slider->primary_btn_text) }}" class="form-control" placeholder="Explore Portfolio">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Smart Action</label>
                        <select name="primary_btn_action" class="form-select">
                            <option value="link" {{ old('primary_btn_action', $slider->primary_btn_action) === 'link' ? 'selected' : '' }}>Scroll / Navigate URL</option>
                            <option value="filter_portfolio" {{ old('primary_btn_action', $slider->primary_btn_action) === 'filter_portfolio' ? 'selected' : '' }}>Filter Portfolio Category</option>
                            <option value="open_ai" {{ old('primary_btn_action', $slider->primary_btn_action) === 'open_ai' ? 'selected' : '' }}>Open Salisdev AI Chatbot</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">URL / Anchor Link</label>
                        <input type="text" name="primary_btn_link" value="{{ old('primary_btn_link', $slider->primary_btn_link) }}" class="form-control" placeholder="#portfolio or /blog">
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Action Param (Portfolio key: <code>mobile</code>, <code>ai</code>, <code>network_security</code>, <code>web</code> — OR initial AI prompt)</label>
                        <input type="text" name="primary_btn_param" value="{{ old('primary_btn_param', $slider->primary_btn_param) }}" class="form-control" placeholder="mobile">
                    </div>

                    <!-- Secondary CTA Smart Action -->
                    <div class="col-12 pt-3 border-top border-secondary border-opacity-25">
                        <h3 class="h6 text-primary mb-2"><i class="fa-solid fa-robot me-1"></i>Secondary CTA Button</h3>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Button Text</label>
                        <input type="text" name="secondary_btn_text" id="in_s_text" value="{{ old('secondary_btn_text', $slider->secondary_btn_text) }}" class="form-control" placeholder="Ask Salisdev AI">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Smart Action</label>
                        <select name="secondary_btn_action" class="form-select">
                            <option value="open_ai" {{ old('secondary_btn_action', $slider->secondary_btn_action) === 'open_ai' ? 'selected' : '' }}>Open Salisdev AI Chatbot</option>
                            <option value="filter_portfolio" {{ old('secondary_btn_action', $slider->secondary_btn_action) === 'filter_portfolio' ? 'selected' : '' }}>Filter Portfolio Category</option>
                            <option value="link" {{ old('secondary_btn_action', $slider->secondary_btn_action) === 'link' ? 'selected' : '' }}>Scroll / Navigate URL</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">URL / Anchor Link</label>
                        <input type="text" name="secondary_btn_link" value="{{ old('secondary_btn_link', $slider->secondary_btn_link) }}" class="form-control" placeholder="#contact">
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Action Param (Portfolio category key OR initial AI prompt)</label>
                        <input type="text" name="secondary_btn_param" value="{{ old('secondary_btn_param', $slider->secondary_btn_param) }}" class="form-control" placeholder="I want to discuss a project...">
                    </div>

                    <div class="col-12 pt-2">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="is_active">Active Slide (Shown on Homepage)</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-cyber px-4"><i class="fa-solid fa-floppy-disk me-2"></i>Save Slide</button>
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Real-Time Live Preview Column -->
    <div class="col-lg-5">
        <div class="admin-card p-3 sticky-top" style="top: 1.5rem;">
            <div class="small font-mono text-info mb-2"><i class="fa-solid fa-eye me-1"></i>LIVE HERO PREVIEW</div>
            <div id="previewBox" class="rounded-3 position-relative overflow-hidden p-4 d-flex flex-column justify-content-center"
                 style="min-height: 310px; background: radial-gradient(circle at top right, rgba(6,182,212,0.28), #0B0F19 70%); background-size: cover; background-position: center; {{ $initialBg ? "background-image: url('{$initialBg}');" : '' }}">
                <div id="previewOverlay" class="position-absolute top-0 start-0 w-100 h-100"
                     style="background: rgba(11, 15, 25, {{ (old('overlay_opacity', $slider->overlay_opacity ?? 75)) / 100 }});"></div>

                <div class="position-relative" style="z-index: 2;">
                    <div id="prev_badge" class="d-inline-block px-3 py-1 rounded-pill font-mono mb-3"
                         style="font-size: 0.68rem; color: #06B6D4; background: rgba(6,182,212,0.12); border: 1px solid rgba(6,182,212,0.35);">
                        {{ old('badge_text', $slider->badge_text ?: 'SALISDEV • DILI, TIMOR-LESTE') }}
                    </div>
                    <h4 id="prev_title" class="fw-bold text-white mb-2">
                        {{ old('title', $slider->title ?: 'Your Hero Headline Preview') }}
                    </h4>
                    <p id="prev_subtitle" class="small text-light opacity-75 mb-4">
                        {{ old('subtitle', $slider->subtitle ?: 'Your subheadline preview appears right here.') }}
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span id="prev_p_btn" class="btn btn-sm btn-cyber px-3">{{ old('primary_btn_text', $slider->primary_btn_text ?: 'Explore Portfolio') }}</span>
                        <span id="prev_s_btn" class="btn btn-sm btn-outline-info px-3">{{ old('secondary_btn_text', $slider->secondary_btn_text ?: 'Ask Salisdev AI') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const bindText = (inId, outId, fallback) => {
        const el = document.getElementById(inId);
        const out = document.getElementById(outId);
        if (!el || !out) return;
        el.addEventListener('input', () => { out.textContent = el.value.trim() || fallback; });
    };
    bindText('in_badge', 'prev_badge', 'SALISDEV');
    bindText('in_title', 'prev_title', 'Your Hero Headline Preview');
    bindText('in_subtitle', 'prev_subtitle', '');
    bindText('in_p_text', 'prev_p_btn', 'Primary CTA');
    bindText('in_s_text', 'prev_s_btn', 'Secondary CTA');

    document.getElementById('in_opacity')?.addEventListener('input', function () {
        document.getElementById('lbl_opacity').textContent = this.value;
        document.getElementById('previewOverlay').style.background = `rgba(11, 15, 25, ${this.value / 100})`;
    });

    document.getElementById('in_bg')?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('previewBox').style.backgroundImage = `url('${e.target.result}')`;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
@endpush
