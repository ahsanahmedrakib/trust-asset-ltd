<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasSlug;

    protected $slugSource = 'name';

    protected $fillable = [
        'name', 'slug', 'designation', 'bio', 'photo', 'email', 'phone',
        'is_leadership', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_leadership' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
