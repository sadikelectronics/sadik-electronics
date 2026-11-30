<?php

namespace App\Support;

use Awcodes\Curator\Models\Media;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageVariants
{
    /** Widths (px) of the small WebP copies: 600 for cards, 1000 for the product page. */
    public const SIZES = [600, 1000];

    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function supports(Media $media): bool
    {
        return in_array(strtolower((string) $media->ext), self::EXTENSIONS, true);
    }

    public static function variantPath(string $path, int $size): string
    {
        $info = pathinfo($path);
        $dir = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'] . '/';

        return $dir . $info['filename'] . '-' . $size . '.webp';
    }

    /** The small copy's URL when it exists, otherwise the original's URL. */
    public static function url(?Media $media, int $size = 600): ?string
    {
        if (!$media) {
            return null;
        }

        if (self::supports($media)) {
            $disk = Storage::disk($media->disk ?: 'public');
            $variant = self::variantPath((string) $media->path, $size);

            if ($disk->exists($variant)) {
                return $disk->url($variant);
            }
        }

        return $media->url;
    }

    /** Create the small copies. Returns how many files were written. */
    public static function generate(Media $media, bool $force = false): int
    {
        if (!self::supports($media)) {
            return 0;
        }

        $disk = Storage::disk($media->disk ?: 'public');

        if (!$disk->exists($media->path)) {
            return 0;
        }

        $manager = new ImageManager(new Driver());
        $written = 0;

        foreach (self::SIZES as $size) {
            $variant = self::variantPath((string) $media->path, $size);

            if (!$force && $disk->exists($variant)) {
                continue;
            }

            try {
                $image = $manager->read($disk->get($media->path));
                $image->scaleDown(width: $size); // never enlarges a small image
                $disk->put($variant, (string) $image->toWebp(quality: 82));
                $written++;
            } catch (\Throwable $e) {
                report($e); // a bad image must never break an upload
            }
        }

        return $written;
    }

    public static function forget(Media $media): void
    {
        $disk = Storage::disk($media->disk ?: 'public');

        foreach (self::SIZES as $size) {
            $disk->delete(self::variantPath((string) $media->path, $size));
        }
    }
}
