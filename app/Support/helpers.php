<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('setting')) {

    function setting(string $key, $default = null)
    {
        return Cache::remember(
            "setting_{$key}",
            3600,
            fn () => optional(
                Setting::where('key', $key)->first()
            )->value ?? $default
        );
    }
}

if (!function_exists('onlyNumbers')) {
    function onlyNumbers(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        return preg_replace('/\D/', '', $value);
    }
}