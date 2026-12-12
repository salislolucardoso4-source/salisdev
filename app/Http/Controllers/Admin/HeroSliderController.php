<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use App\Services\AuditService;
use App\Services\PortfolioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroSliderController extends Controller
{
    public function __construct(protected PortfolioService $portfolioService) {}

    public function index(): View
    {
        $sliders = HeroSlider::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create(): View
    {
        $nextOrder = (HeroSlider::max('sort_order') ?? 0) + 1;
        return view('admin.sliders.create', [
            'slider' => new HeroSlider([
                'overlay_opacity' => 75,
                'primary_btn_action' => 'link',
                'secondary_btn_action' => 'open_ai',
                'sort_order' => $nextOrder,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSlide($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? ((HeroSlider::max('sort_order') ?? 0) + 1);

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('sliders', 'public');
        }

        $slider = HeroSlider::create($data);
        $this->flushSliderCache();
        AuditService::record('slider.created', 'HeroSlider', $slider->id, ['title' => $slider->title]);

        return redirect()->route('admin.sliders.index')->with('success', 'Hero slide created successfully.');
    }

    public function edit(HeroSlider $slider): View
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, HeroSlider $slider): RedirectResponse
    {
        $data = $this->validateSlide($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_background_image') && $slider->background_image) {
            Storage::disk('public')->delete($slider->background_image);
            $data['background_image'] = null;
        }

        if ($request->hasFile('background_image')) {
            if ($slider->background_image) {
                Storage::disk('public')->delete($slider->background_image);
            }
            $data['background_image'] = $request->file('background_image')->store('sliders', 'public');
        }

        $slider->update($data);
        $this->flushSliderCache();
        AuditService::record('slider.updated', 'HeroSlider', $slider->id, ['title' => $slider->title]);

        return redirect()->route('admin.sliders.index')->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(HeroSlider $slider): RedirectResponse
    {
        if ($slider->background_image) {
            Storage::disk('public')->delete($slider->background_image);
        }

        $id = $slider->id;
        $slider->delete();
        $this->flushSliderCache();
        AuditService::record('slider.deleted', 'HeroSlider', $id);

        return redirect()->route('admin.sliders.index')->with('success', 'Hero slide deleted.');
    }

    public function toggle(HeroSlider $slider): JsonResponse|RedirectResponse
    {
        $slider->update(['is_active' => ! $slider->is_active]);
        $this->flushSliderCache();
        AuditService::record('slider.toggled', 'HeroSlider', $slider->id, ['is_active' => $slider->is_active]);

        if (request()->expectsJson()) {
            return response()->json([
                'id' => $slider->id,
                'is_active' => $slider->is_active,
            ]);
        }

        return back()->with('success', 'Slide visibility updated.');
    }

    public function move(Request $request, HeroSlider $slider): RedirectResponse
    {
        $direction = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ])['direction'];

        $ordered = HeroSlider::orderBy('sort_order')->orderBy('id')->get()->values();
        $idx = $ordered->search(fn (HeroSlider $item) => $item->id === $slider->id);

        if ($idx !== false) {
            $swapIdx = $direction === 'up' ? $idx - 1 : $idx + 1;
            if ($swapIdx >= 0 && $swapIdx < $ordered->count()) {
                $target = $ordered[$swapIdx];
                $oldOrder = $slider->sort_order;
                $slider->update(['sort_order' => $target->sort_order]);
                $target->update(['sort_order' => $oldOrder === $target->sort_order ? ($direction === 'up' ? $oldOrder + 1 : max(0, $oldOrder - 1)) : $oldOrder]);
                $this->flushSliderCache();
            }
        }

        return back()->with('success', 'Slide order updated.');
    }

    protected function validateSlide(Request $request): array
    {
        return $request->validate([
            'badge_text' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:220'],
            'subtitle' => ['nullable', 'string', 'max:600'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'overlay_opacity' => ['required', 'integer', 'min:0', 'max:100'],
            'primary_btn_text' => ['nullable', 'string', 'max:80'],
            'primary_btn_link' => ['nullable', 'string', 'max:255'],
            'primary_btn_action' => ['required', 'in:link,filter_portfolio,open_ai'],
            'primary_btn_param' => ['nullable', 'string', 'max:255'],
            'secondary_btn_text' => ['nullable', 'string', 'max:80'],
            'secondary_btn_link' => ['nullable', 'string', 'max:255'],
            'secondary_btn_action' => ['required', 'in:link,filter_portfolio,open_ai'],
            'secondary_btn_param' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    protected function flushSliderCache(): void
    {
        Cache::forget('active_hero_sliders');
        $this->portfolioService->clearCache();
    }
}
