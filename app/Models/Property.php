<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Property extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'category', 'location', 'short_description', 'description',
        'details', 'features', 'gallery', 'location_map', 'floor_plan',
        'total_area', 'bedrooms', 'bathrooms', 'garage', 'price', 'image',
        'is_featured', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'garage' => 'integer',
            'details' => 'array',
            'features' => 'array',
            'gallery' => 'array',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
