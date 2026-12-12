<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HeroSlider extends Model
{
    protected $fillable = [
        'badge_text',
        'title',
        'subtitle',
        'background_image',
        'overlay_opacity',
        'primary_btn_text',
        'primary_btn_link',
        'primary_btn_action',
        'primary_btn_param',
        'secondary_btn_text',
        'secondary_btn_link',
        'secondary_btn_action',
        'secondary_btn_param',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'overlay_opacity' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
