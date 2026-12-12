<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServicePillar extends Model
{
    protected $fillable = [
        'slug',
        'pillar_tag',
        'title',
        'subtitle',
        'description',
        'capabilities',
        'translations',
        'icon',
        'cta_text',
        'cta_action',
        'cta_param',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'capabilities' => 'array',
        'translations' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();

        if ($locale !== 'en' && is_array($this->translations)) {
            $translated = data_get($this->translations, "{$locale}.{$field}");
            if (is_string($translated) && trim($translated) !== '') {
                return $translated;
            }
        }

        return $this->{$field};
    }
}
