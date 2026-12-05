<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\LogsActivity;
use App\Support\SiteCache;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteSetting extends Model
{
    use FlushesSiteCache, LogsActivity;

    public const NETWORKS = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'youtube' => 'YouTube',
        'linkedin' => 'LinkedIn',
        'tiktok' => 'TikTok',
        'twitter' => 'X (Twitter)',
        'whatsapp' => 'WhatsApp',
    ];

    protected $guarded = ['id'];

    private static ?self $cache = null;

    protected function casts(): array
    {
        return [
            'header_menu' => 'array',
            'footer_columns' => 'array',
            'social_links' => 'array',
            'announcement_enabled' => 'boolean',
            'bangla_enabled' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Keep the cache time up to date the moment staff save it.
        static::saved(fn (self $s) => Cache::forever(
            'site.cache_minutes',
            (int) ($s->cache_minutes ?? 60)
        ));
    }

    public static function current(): self
    {
        if (self::$cache) {
            return self::$cache;
        }

        try {
            $row = SiteCache::remember('site.setting', function () {
                $row = self::query()->first();

                if ($row) {
                    Cache::forever('site.cache_minutes', (int) ($row->cache_minutes ?? 60));
                }

                return $row;
            });

            return self::$cache = $row ?? self::create(['site_name' => 'Sadik Electronics']);
        } catch (QueryException $e) {
            // Table not migrated yet: fall back to defaults so pages still render.
            return new self(['site_name' => 'Sadik Electronics']);
        }
    }

    public function fileUrl(mixed $value): ?string
    {
        if (is_array($value)) {
            $value = reset($value) ?: null;
        }

        return $value ? Storage::disk('public')->url($value) : null;
    }

    /** Url of a Curator media record (the media picker stores its id). */
    public function mediaUrl(mixed $value): ?string
    {
        if (is_array($value)) {
            $value = $value['id'] ?? reset($value);
        }

        return is_numeric($value)
            ? Media::find((int) $value)?->url
            : null;
    }

    public function logoUrl(): ?string
    {
        return $this->fileUrl($this->logo);
    }

    public function footerLogoUrl(): ?string
    {
        return $this->fileUrl($this->footer_logo) ?: $this->logoUrl();
    }

    public function faviconUrl(): ?string
    {
        return $this->fileUrl($this->favicon);
    }

    /** @return string[] one phone number per line in the admin field */
    public function phones(): array
    {
        return collect(preg_split('/\R+/', (string) $this->phone))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->values()
            ->all();
    }

    public function firstPhone(): ?string
    {
        return $this->phones()[0] ?? null;
    }

    /** @return array<int,array{network:string,label:string,url:string}> in the order set in admin */
    public function socials(): array
    {
        $out = [];

        foreach ($this->social_links ?? [] as $item) {
            $network = $item['network'] ?? null;
            $url = trim((string) ($item['url'] ?? ''));

            if (! $network || $url === '' || ! isset(self::NETWORKS[$network])) {
                continue;
            }

            if ($network === 'whatsapp' && ! Str::startsWith($url, 'http')) {
                $url = 'https://wa.me/'.preg_replace('/\D+/', '', $url);
            }

            $out[] = ['network' => $network, 'label' => self::NETWORKS[$network], 'url' => $url];
        }

        return $out;
    }
}
