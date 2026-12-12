<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'challenge',
        'solution',
        'tech_stack',
        'pillars',
        'impact_metrics',
        'thumbnail',
        'architecture_diagram',
        'live_url',
        'github_url',
        'is_featured',
        'sort_order',
        'views',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'pillars' => 'array',
        'impact_metrics' => 'array',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'views' => 'integer',
    ];

    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PortfolioImage::class)->orderBy('sort_order');
    }
}
