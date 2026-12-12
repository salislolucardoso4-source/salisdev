<?php

namespace App\Services;

use App\Models\SiteSetting;

class SeoService
{
    public function getMeta(?string $title = null, ?string $description = null): array
    {
        return [
            'title' => $title ?: SiteSetting::getValue('seo_title', 'Salisdev — Salistiao Alfaya Cardoso | Mobile, AI & Network Security Engineer'),
            'description' => $description ?: SiteSetting::getValue('seo_description', 'Salisdev (salisdev.com) — Portfolio of Salistiao Alfaya Cardoso, Android & iOS Developer, AI Engineer, and Network & Security Specialist in Dili, Timor-Leste.'),
            'url' => url()->current(),
        ];
    }
}
