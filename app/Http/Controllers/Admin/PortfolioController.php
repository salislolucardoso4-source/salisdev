<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Services\AuditService;
use App\Services\PortfolioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(protected PortfolioService $portfolioService) {}

    public function index(): View
    {
        $portfolios = Portfolio::orderBy('sort_order')->latest()->get();
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        return view('admin.portfolios.form', ['portfolio' => new Portfolio()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePortfolio($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['tech_stack'] = $this->parseTechStack($request->input('tech_stack_csv', ''));
        $data['pillars'] = array_values(array_intersect($request->input('pillars', []), ['BUILD', 'RUN', 'SECURE']));
        $data['impact_metrics'] = $this->parseImpactMetrics($request->input('impact_metrics_lines', ''));
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('portfolios', 'public');
        }
        if ($request->hasFile('architecture_diagram')) {
            $data['architecture_diagram'] = $request->file('architecture_diagram')->store('portfolios/architectures', 'public');
        }

        $portfolio = Portfolio::create($data);
        $this->storeGalleryImages($request, $portfolio);

        $this->portfolioService->clearCache();
        AuditService::record('portfolio.created', 'Portfolio', $portfolio->id, ['title' => $portfolio->title]);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio project created.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $portfolio->load('images');
        return view('admin.portfolios.form', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $this->validatePortfolio($request);
        $data['tech_stack'] = $this->parseTechStack($request->input('tech_stack_csv', ''));
        $data['pillars'] = array_values(array_intersect($request->input('pillars', []), ['BUILD', 'RUN', 'SECURE']));
        $data['impact_metrics'] = $this->parseImpactMetrics($request->input('impact_metrics_lines', ''));
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) {
                Storage::disk('public')->delete($portfolio->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('portfolios', 'public');
        }
        if ($request->hasFile('architecture_diagram')) {
            if ($portfolio->architecture_diagram) {
                Storage::disk('public')->delete($portfolio->architecture_diagram);
            }
            $data['architecture_diagram'] = $request->file('architecture_diagram')->store('portfolios/architectures', 'public');
        }

        $portfolio->update($data);
        $this->storeGalleryImages($request, $portfolio);

        $this->portfolioService->clearCache();
        AuditService::record('portfolio.updated', 'Portfolio', $portfolio->id, ['title' => $portfolio->title]);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio project updated.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if ($portfolio->thumbnail) {
            Storage::disk('public')->delete($portfolio->thumbnail);
        }
        if ($portfolio->architecture_diagram) {
            Storage::disk('public')->delete($portfolio->architecture_diagram);
        }
        foreach ($portfolio->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $id = $portfolio->id;
        $portfolio->delete();
        $this->portfolioService->clearCache();
        AuditService::record('portfolio.deleted', 'Portfolio', $id);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portfolio project deleted.');
    }

    protected function validatePortfolio(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'in:mobile,ai,network_security,web'],
            'summary' => ['required', 'string', 'max:1000'],
            'challenge' => ['required', 'string'],
            'solution' => ['required', 'string'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'architecture_diagram' => ['nullable', 'image', 'max:4096'],
            'gallery.*' => ['nullable', 'image', 'max:3072'],
        ]);
    }

    protected function storeGalleryImages(Request $request, Portfolio $portfolio): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }
        $order = $portfolio->images()->count();
        foreach ($request->file('gallery') as $file) {
            $path = $file->store('portfolios/gallery', 'public');
            PortfolioImage::create([
                'portfolio_id' => $portfolio->id,
                'image_path' => $path,
                'sort_order' => ++$order,
            ]);
        }
    }

    protected function parseTechStack(string $csv): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $csv))));
    }

    protected function parseImpactMetrics(string $lines): array
    {
        $result = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($lines)) as $line) {
            if (str_contains($line, ':')) {
                [$label, $value] = array_map('trim', explode(':', $line, 2));
                if ($label !== '' && $value !== '') {
                    $result[] = ['label' => $label, 'value' => $value];
                }
            }
        }
        return $result;
    }

    protected function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (Portfolio::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
