<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\HeroSlider;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\ServicePillar;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;

class PortfolioService
{
    public function getHomepageData(): array
    {
        $sliders = Cache::remember('active_hero_sliders', 600, function () {
            return HeroSlider::active()->get();
        });

        $data = Cache::remember('salisdev.homepage_data', 300, function () {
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
                'servicePillars' => ServicePillar::active()->get(),
            ];
        });

        return array_merge($data, ['sliders' => $sliders]);
    }

    public function clearCache(): void
    {
        Cache::forget('active_hero_sliders');
        Cache::forget('salisdev.homepage_data');
        Cache::forget('salisdev.site_settings');
    }
}
