<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvProfile extends Model
{
    protected $fillable = [
        'full_name',
        'headline',
        'location',
        'phone',
        'email',
        'website',
        'years_experience',
        'countries_experience',
        'summary',
        'languages',
    ];

    protected $casts = [
        'languages' => 'array',
    ];
}
