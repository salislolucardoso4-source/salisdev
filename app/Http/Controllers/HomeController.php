<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Models\ContactMessage;
use App\Models\CvEntry;
use App\Models\CvProfile;
use App\Models\SiteSetting;
use App\Services\PortfolioService;
use App\Services\SeoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected PortfolioService $portfolioService,
        protected SeoService $seoService,
    ) {}

    public function index(): View
    {
        $data = $this->portfolioService->getHomepageData();
        $settings = SiteSetting::allCached();
        $seo = $this->seoService->getMeta();

        return view('welcome', array_merge($data, [
            'settings' => $settings,
            'seo' => $seo,
        ]));
    }

    public function cv(): View
    {
        $data = $this->portfolioService->getHomepageData();
        $settings = SiteSetting::allCached();
        $cvProfile = CvProfile::first();
        $cvEntries = CvEntry::active()->get()->groupBy('section_type');

        return view('cv', array_merge($data, [
            'settings' => $settings,
            'cvProfile' => $cvProfile,
            'cvEntries' => $cvEntries,
        ]));
    }

    public function switchLocale(string $locale): RedirectResponse
    {
        if (in_array($locale, SetLocale::SUPPORTED_LOCALES, true)) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }

    public function storeContact(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        ContactMessage::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('messages.contact_success'),
            ], 201);
        }

        return redirect()->back()->with('contact_success', __('messages.contact_success'));
    }
}
