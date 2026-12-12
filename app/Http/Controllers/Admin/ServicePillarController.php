<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePillar;
use App\Services\AuditService;
use App\Services\PortfolioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServicePillarController extends Controller
{
    public function __construct(protected PortfolioService $portfolioService) {}

    public function index(): View
    {
        $pillars = ServicePillar::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.services.index', compact('pillars'));
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'pillar' => new ServicePillar([
                'pillar_tag' => 'BUILD',
                'icon' => 'fa-solid fa-cubes',
                'cta_action' => 'open_ai',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePillar($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['capabilities'] = $this->parseLines($request->input('capabilities_lines', ''));
        $data['translations'] = $this->parseTranslations($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $pillar = ServicePillar::create($data);
        $this->portfolioService->clearCache();
        AuditService::record('service_pillar.created', 'ServicePillar', $pillar->id, ['title' => $pillar->title]);

        return redirect()->route('admin.services.index')->with('success', 'Service pillar created.');
    }

    public function edit(ServicePillar $service): View
    {
        return view('admin.services.form', ['pillar' => $service]);
    }

    public function update(Request $request, ServicePillar $service): RedirectResponse
    {
        $data = $this->validatePillar($request);
        $data['capabilities'] = $this->parseLines($request->input('capabilities_lines', ''));
        $data['translations'] = $this->parseTranslations($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $service->update($data);
        $this->portfolioService->clearCache();
        AuditService::record('service_pillar.updated', 'ServicePillar', $service->id, ['title' => $service->title]);

        return redirect()->route('admin.services.index')->with('success', 'Service pillar updated.');
    }

    public function destroy(ServicePillar $service): RedirectResponse
    {
        $id = $service->id;
        $service->delete();
        $this->portfolioService->clearCache();
        AuditService::record('service_pillar.deleted', 'ServicePillar', $id);

        return redirect()->route('admin.services.index')->with('success', 'Service pillar deleted.');
    }

    protected function validatePillar(Request $request): array
    {
        return $request->validate([
            'pillar_tag' => ['required', 'in:BUILD,RUN,SECURE'],
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:1200'],
            'icon' => ['required', 'string', 'max:80'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_action' => ['required', 'in:filter_portfolio,open_ai,link'],
            'cta_param' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    protected function parseLines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    protected function parseTranslations(Request $request): array
    {
        $raw = $request->input('translations', []);
        $clean = [];
        foreach (['tet', 'pt', 'id'] as $loc) {
            $clean[$loc] = [
                'title' => trim((string) data_get($raw, "{$loc}.title", '')),
                'subtitle' => trim((string) data_get($raw, "{$loc}.subtitle", '')),
                'description' => trim((string) data_get($raw, "{$loc}.description", '')),
                'cta_text' => trim((string) data_get($raw, "{$loc}.cta_text", '')),
            ];
        }
        return $clean;
    }

    protected function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (ServicePillar::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
