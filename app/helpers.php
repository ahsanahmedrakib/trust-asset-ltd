<?php

use App\Models\Setting;

if (! function_exists('media_url')) {
    /**
     * Resolve a stored media path to a public URL.
     * Seeded assets live under /public/images and admin uploads are stored
     * directly under /public/uploads, so every relative path is public.
     */
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback ? asset($fallback) : null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('setting')) {
    /**
     * Read a site setting with an optional default.
     */
    function setting(string $key, ?string $default = null): ?string
    {
        static $cache = [];

        if (! array_key_exists($key, $cache)) {
            $cache[$key] = Setting::query()->where('key', $key)->value('value');
        }

        return $cache[$key] ?? $default;
    }
}

if (! function_exists('site_setting')) {
    /**
     * Shorthand used across views for site wide settings.
     */
    function site_setting(string $key, ?string $default = null): ?string
    {
        return setting($key, $default);
    }
}
