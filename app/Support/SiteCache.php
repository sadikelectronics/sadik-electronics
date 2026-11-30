<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

class SiteCache
{
    /** Every key this class manages, so one call can clear them all. */
    public const KEYS = ['site.setting', 'site.chat', 'home.content'];

    /** How long to cache, in minutes. Set in admin: Site Settings. 0 = caching off. */
    public static function minutes(): int
    {
        $minutes = Cache::get('site.cache_minutes');

        return $minutes === null ? 60 : max(0, (int) $minutes);
    }

    public static function remember(string $key, Closure $callback): mixed
    {
        $value = Cache::get($key);

        if ($value !== null) {
            return $value;
        }

        $value = $callback();
        $minutes = self::minutes();

        if ($minutes > 0 && $value !== null) {
            Cache::put($key, $value, $minutes * 60);
        }

        return $value;
    }

    public static function flush(): void
    {
        foreach (self::KEYS as $key) {
            Cache::forget($key);
        }
    }
}
