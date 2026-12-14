<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting:{$key}", function () use ($key, $default) {
            return static::where('key', $key)->value('value') ?? $default;
        });
    }

    /**
     * Locale-aware lookup. Arabic (the base locale) reads the plain key; every
     * other locale reads a suffixed sibling (e.g. `hero_title_en`). The default
     * is per-locale too — pass a translated lang string so each locale falls
     * back to its own copy when the admin hasn't set a value.
     */
    public static function getLocalized(string $key, mixed $default = null): mixed
    {
        $locale = app()->getLocale();
        $suffix = $locale === 'ar' ? '' : "_{$locale}";

        return static::get($key.$suffix, $default);
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("setting:{$key}");
    }
}
