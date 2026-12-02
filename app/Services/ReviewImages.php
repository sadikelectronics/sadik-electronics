<?php

namespace App\Services;

use Awcodes\Curator\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReviewImages
{
    /** Stores the file on the public disk and returns the Curator media id. */
    public static function store(UploadedFile $file): int
    {
        $disk = 'public';
        $directory = 'reviews';

        $size = @getimagesize($file->getRealPath()) ?: [null, null];
        // Extension comes from the real file content, never from the customer's file name.
        $ext = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw ValidationException::withMessages([
                'images' => 'Only JPG, PNG or WEBP images are allowed.',
            ]),
        };
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'review';
        $name = $base.'-'.Str::random(8);

        $path = $file->storeAs($directory, $name.'.'.$ext, $disk);

        $attributes = [
            'disk' => $disk,
            'directory' => $directory,
            'visibility' => 'public',
            'name' => $name,
            'path' => $path,
            'width' => $size[0],
            'height' => $size[1],
            'size' => $file->getSize(),
            'type' => $file->getMimeType(),
            'ext' => $ext,
            'alt' => null,
            'title' => $file->getClientOriginalName(),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $table = (new Media)->getTable();
        $attributes = array_intersect_key($attributes, array_flip(Schema::getColumnListing($table)));

        return Media::forceCreate($attributes)->id;
    }
}
