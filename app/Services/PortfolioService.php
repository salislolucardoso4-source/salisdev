<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;

class PortfolioService
{
    public function getHomepageData(): array
    {
        return Cache::remember('salisdev.homepage_data', 300, function () {
            return [
                'portfolios' => Portfolio::with('images')
                    ->orderBy('sort_order')
                    ->orderByDesc('is_featured')
                    ->get(),
                'latestPosts' => BlogPost::with('category')
                    ->where('is_published', true)
                    ->orderByDesc('published_at')
                    ->orderByDesc('id')
                    ->take(3)
                    ->get(),
                'partners' => Partner::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
                'testimonials' => Testimonial::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
            ];
        });
    }

    public function clearCache(): void
    {
        Cache::forget('salisdev.homepage_data');
        Cache::forget('salisdev.site_settings');
    }
}
