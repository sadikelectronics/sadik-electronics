<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use App\Models\Concerns\LogsActivity;

class Redirection extends Model
{
    use LogsActivity;
    protected $fillable = ['source_url', 'destination_url', 'type', 'status'];

    protected $casts = ['type' => 'integer'];

    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget('redirections.map'));
        static::deleted(fn() => Cache::forget('redirections.map'));
    }

    /** "https://old.com/Product/abc/?x=1" -> "/product/abc?x=1" (path lower-cased, host dropped). */
    public static function normalize(string $url): string
    {
        $url = trim($url);
        $path = '/' . trim((string) (parse_url($url, PHP_URL_PATH) ?: ''), '/');
        $query = parse_url($url, PHP_URL_QUERY);

        return strtolower($path) . ($query ? '?' . $query : '');
    }

    public function setSourceUrlAttribute(string $value): void
    {
        $this->attributes['source_url'] = self::normalize($value);
    }

    /** All active redirects as [source => ['to' => ..., 'type' => ...]], cached. */
    public static function map(): array
    {
        return Cache::rememberForever('redirections.map', function () {
            return static::where('status', 'active')
                ->get(['source_url', 'destination_url', 'type'])
                ->mapWithKeys(fn($r) => [$r->source_url => ['to' => $r->destination_url, 'type' => $r->type]])
                ->all();
        });
    }
}
