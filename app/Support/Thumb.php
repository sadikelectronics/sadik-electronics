<?php

namespace App\Support;

use Awcodes\Curator\Models\Media;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Throwable;

class Thumb
{
    /** Small cached WebP copy of a Curator image; falls back to the original on any problem. */
    public static function url(Media $media, int $size = 240): string
    {
        $original = $media->url;

        if (! in_array((string) $media->type, ['image/png', 'image/jpeg', 'image/webp'], true)) {
            return $original;
        }

        $path = 'thumbs/'.$size.'/'.$media->id.'-'.($media->updated_at?->timestamp ?? 0).'.webp';
        $public = Storage::disk('public');

        try {
            if (! $public->exists($path)) {
                $source = Storage::disk($media->disk ?: 'public')->get($media->path);

                $bytes = (new ImageManager(new Driver))
                    ->read($source)
                    ->scaleDown($size, $size)
                    ->toWebp(82)
                    ->toString();

                $public->put($path, $bytes);
            }

            return $public->url($path);
        } catch (Throwable $e) {
            report($e);

            return $original;
        }
    }
}
