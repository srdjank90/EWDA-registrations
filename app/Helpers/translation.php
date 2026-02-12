<?php

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

if (!function_exists('translate')) {
    function translate($key, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        // Cache translations to improve performance
        return Cache::rememberForever("translation.{$locale}.{$key}", function () use ($key, $locale) {
            return Translation::where('key', $key)->where('locale', $locale)->value('value') ?? $key;
        });
    }
}
