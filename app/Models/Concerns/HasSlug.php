<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $source = $model->slugSource ?? 'title';
                $base = Str::slug((string) $model->{$source}) ?: 'item';
                $slug = $base;
                $i = 1;

                while (static::query()->where('slug', $slug)->whereKeyNot($model->getKey())->exists()) {
                    $slug = $base.'-'.$i++;
                }

                $model->slug = $slug;
            }
        });
    }
}
