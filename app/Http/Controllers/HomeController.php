<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Portfolio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->get();

        $latestPosts = BlogPost::with('category')
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('welcome', compact('portfolios', 'latestPosts'));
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
