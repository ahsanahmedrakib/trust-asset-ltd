<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    use HasSlug;

    protected $fillable = ['name', 'slug', 'sort_order'];

    protected $slugSource = 'name';

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class);
    }
}
