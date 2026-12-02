<?php

namespace App\Models\Concerns;

use App\Support\SiteCache;

/** Clears the cached site data whenever staff save or delete one of these records. */
trait FlushesSiteCache
{
    protected static function bootFlushesSiteCache(): void
    {
        static::saved(fn () => SiteCache::flush());
        static::deleted(fn () => SiteCache::flush());
    }
}
