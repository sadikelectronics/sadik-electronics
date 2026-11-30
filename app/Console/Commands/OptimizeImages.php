<?php

namespace App\Console\Commands;

use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;
use Illuminate\Console\Command;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--force : Rebuild copies that already exist}';

    protected $description = 'Create small WebP copies (600px and 1000px) of every media image';

    public function handle(): int
    {
        $total = Media::count();
        $done = 0;
        $files = 0;

        $this->info("Checking {$total} media files...");

        Media::query()->orderBy('id')->each(function (Media $media) use (&$done, &$files) {
            $files += ImageVariants::generate($media, (bool) $this->option('force'));
            $done++;
        });

        $this->info("Done: {$done} images checked, {$files} new files written.");

        return self::SUCCESS;
    }
}
