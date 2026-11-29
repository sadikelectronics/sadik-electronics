<?php

namespace App\Console\Commands;

use App\Services\ProductFeedService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateTikTokFeed extends Command
{
    protected $signature = 'feeds:tiktok';

    protected $description = 'Build the TikTok catalog CSV from the published products';

    /** TikTok catalog template columns, in the template's order. */
    private array $columns = [
        'sku_id', 'title', 'description', 'availability', 'condition', 'price', 'link', 'image_link', 'brand',
        'video_link', 'additional_image_link', 'age_group', 'color', 'gender', 'item_group_id',
        'google_product_category', 'material', 'pattern', 'product_type', 'sale_price',
        'sale_price_effective_date', 'shipping', 'shipping_weight', 'gtin', 'mpn', 'size', 'tax',
        'ios_url', 'ios_app_store_id', 'ios_app_name', 'iPhone_url', 'iPhone_app_store_id', 'iPhone_app_name',
        'iPad_url', 'iPad_app_store_id', 'iPad_app_name', 'android_url', 'android_package', 'android_app_name',
        'custom_label_0', 'custom_label_1', 'custom_label_2', 'custom_label_3', 'custom_label_4',
    ];

    public function handle(ProductFeedService $feed): int
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('feeds');

        $path = $disk->path('feeds/tiktok.csv');
        $csv = fopen($path . '.tmp', 'w');
        fputcsv($csv, $this->columns, ',', '"', '');

        $count = 0;
        $skipped = [];

        foreach ($feed->items() as $item) {
            $row = $this->row($item, $skipped);

            if ($row) {
                fputcsv($csv, $row, ',', '"', '');
                $count++;
            }
        }

        fclose($csv);

        // Replace the live file only after the new one is complete.
        rename($path . '.tmp', $path);
        $this->info("tiktok.csv written: {$count} products.");

        // Products rejected by the feed service, then those rejected for TikTok only.
        $allSkipped = array_merge($feed->skipped, $skipped);

        if ($allSkipped) {
            $this->warn(count($allSkipped) . ' product(s) left out of tiktok.csv:');
            foreach ($allSkipped as $s) {
                $this->line("  #{$s['id']} {$s['name']} — {$s['reason']}");
            }
        }

        return self::SUCCESS;
    }

    /** One CSV row in the template's column order, or null when the product has no JPG/PNG image. */
    private function row(array $i, array &$skipped): ?array
    {
        // Only JPG and PNG images are used for TikTok.
        $images = collect(array_merge([$i['image_link']], $i['additional_images']))
            ->filter(fn ($u) => preg_match('~\.(jpe?g|png)(\?.*)?$~i', (string) $u))
            ->values();

        if ($images->isEmpty()) {
            $skipped[] = ['id' => $i['id'], 'name' => $i['title'], 'reason' => 'no JPG or PNG image (TikTok does not accept WebP)'];

            return null;
        }

        $row = [
            'sku_id' => $i['id'],
            'title' => $i['title'],
            'description' => $i['description'],
            'availability' => ucfirst($i['availability']),   // In stock / Out of stock
            'condition' => 'New',
            'price' => $i['price'],
            'link' => $i['link'],
            'image_link' => $images->first(),
            'brand' => $i['brand'],
            'additional_image_link' => $images->slice(1, 10)->implode(','),
            'product_type' => (string) $i['product_type'],
            'sale_price' => (string) $i['sale_price'],
        ];

        return array_map(fn ($col) => $row[$col] ?? '', $this->columns);
    }
}
