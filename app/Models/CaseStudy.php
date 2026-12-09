<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory;

    protected $table = 'case_studies';

    protected $fillable = [
        'slug',
        'name',
        'sector',
        'city',
        'website',
        'logo',
        'hero_subtitle',
        'services',
        'related_products',
        'meta',
        'challenge',
        'solution_intro',
        'solution_points',
        'results',
        'faqs',
        'order',
        'is_active',
    ];

    protected $casts = [
        'services' => 'array',
        'related_products' => 'array',
        'meta' => 'array',
        'challenge' => 'array',
        'solution_points' => 'array',
        'results' => 'array',
        'faqs' => 'array',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function client()
    {
        return $this->hasOne(Client::class, 'slug', 'slug');
    }
}
