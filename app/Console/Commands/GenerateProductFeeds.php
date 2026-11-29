<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Services\ProductFeedService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use XMLWriter;

class GenerateProductFeeds extends Command
{
    protected $signature = 'feeds:generate';

    protected $description = 'Build the product feed files (Facebook / Instagram and Google XML) from the published products';

    /** XML files: file name => channel */
    private array $files = [
        'meta.xml' => 'meta',
        'google.xml' => 'google',
    ];

    public function handle(ProductFeedService $feed): int
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('feeds');

        $site = SiteSetting::current()->site_name;

        // One writer per XML file; all are filled in a single pass over the products.
        $writers = [];
        foreach ($this->files as $file => $channel) {
            $writers[$file] = $this->open($disk->path('feeds/' . $file) . '.tmp', $site, $feed->baseUrl());
        }

        $count = 0;

        foreach ($feed->items() as $item) {
            foreach ($this->files as $file => $channel) {
                $this->writeItem($writers[$file], $item, $channel);
            }

            $count++;
        }

        foreach ($this->files as $file => $channel) {
            $w = $writers[$file];
            $w->endElement(); // channel
            $w->endElement(); // rss
            $w->endDocument();
            $w->flush();

            // Replace the live file only after the new one is complete.
            $path = $disk->path('feeds/' . $file);
            rename($path . '.tmp', $path);

            $this->info("{$file} written: {$count} products.");
        }

        if ($feed->skipped) {
            $this->warn(count($feed->skipped) . ' product(s) left out of the XML feeds:');
            foreach ($feed->skipped as $s) {
                $this->line("  #{$s['id']} {$s['name']} — {$s['reason']}");
            }
        }

        return self::SUCCESS;
    }

    private function open(string $tmp, string $site, string $baseUrl): XMLWriter
    {
        $w = new XMLWriter();
        $w->openUri($tmp);
        $w->setIndent(true);
        $w->startDocument('1.0', 'UTF-8');

        $w->startElement('rss');
        $w->writeAttribute('version', '2.0');
        $w->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
        $w->startElement('channel');
        $w->writeElement('title', $site);
        $w->writeElement('link', $baseUrl);
        $w->writeElement('description', $site . ' product feed');

        return $w;
    }

    private function writeItem(XMLWriter $w, array $i, string $channel): void
    {
        $w->startElement('item');
        $w->writeElement('g:id', $i['id']);
        $w->writeElement('g:title', $i['title']);
        $w->writeElement('g:description', $i['description']);
        $w->writeElement('g:link', $i['link']);
        $w->writeElement('g:image_link', $i['image_link']);
        foreach ($i['additional_images'] as $img) {
            $w->writeElement('g:additional_image_link', $img);
        }
        $w->writeElement('g:price', $i['price']);
        if ($i['sale_price']) {
            $w->writeElement('g:sale_price', $i['sale_price']);
        }

        // Google wants in_stock / out_of_stock; Meta takes "in stock" / "out of stock".
        $w->writeElement(
            'g:availability',
            $channel === 'google' ? str_replace(' ', '_', $i['availability']) : $i['availability']
        );

        $w->writeElement('g:condition', $i['condition']);
        $w->writeElement('g:brand', $i['brand']);

        if ($i['product_type']) {
            $w->writeElement('g:product_type', $i['product_type']);
        }

        // No GTIN / MPN stored, so tell Google that the product has no identifier.
        if ($channel === 'google') {
            $w->writeElement('g:identifier_exists', 'no');
        }

        $w->endElement(); // item
    }
}
