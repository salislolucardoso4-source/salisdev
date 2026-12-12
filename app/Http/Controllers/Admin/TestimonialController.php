<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\AuditService;
use App\Services\PortfolioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(protected PortfolioService $portfolioService) {}

    public function index(): View
    {
        $testimonials = Testimonial::orderBy('sort_order')->latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['is_active' => true, 'rating' => 5])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:140'],
            'organization' => ['required', 'string', 'max:160'],
            'project_tag' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:1500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $t = Testimonial::create($data);
        $this->portfolioService->clearCache();
        AuditService::record('testimonial.created', 'Testimonial', $t->id);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:140'],
            'organization' => ['required', 'string', 'max:160'],
            'project_tag' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:1500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $testimonial->update($data);
        $this->portfolioService->clearCache();
        AuditService::record('testimonial.updated', 'Testimonial', $testimonial->id);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        $this->portfolioService->clearCache();
        AuditService::record('testimonial.deleted', 'Testimonial', $testimonial->id);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }
}
