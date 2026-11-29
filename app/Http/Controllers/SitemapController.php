<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomPage;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $urls = [
                ['loc' => url('/'), 'freq' => 'daily', 'prio' => '1.0'],
                ['loc' => route('offers.index'), 'freq' => 'daily', 'prio' => '0.6'],
            ];

            // Categories
            $categories = Category::query()
                ->when(Schema::hasColumn('categories', 'is_active'), fn($q) => $q->where('is_active', true))
                ->get(['slug', 'updated_at']);

            foreach ($categories as $c) {
                $urls[] = [
                    'loc' => route('category.show', $c->slug),
                    'lastmod' => optional($c->updated_at)->toAtomString(),
                    'freq' => 'daily',
                    'prio' => '0.8',
                ];
            }

            // Products (published only)
            Product::query()
                ->where('status', 'published')
                ->select(['slug', 'updated_at'])
                ->orderBy('id')
                ->chunk(500, function ($products) use (&$urls) {
                    foreach ($products as $p) {
                        $urls[] = [
                            'loc' => route('product.show', $p->slug),
                            'lastmod' => optional($p->updated_at)->toAtomString(),
                            'freq' => 'weekly',
                            'prio' => '0.9',
                        ];
                    }
                });

            // Offer pages (skipped automatically if the model/table is different)
            if (class_exists(\App\Models\Offer::class) && Schema::hasColumn('offers', 'slug')) {
                $offers = \App\Models\Offer::query()
                    ->when(Schema::hasColumn('offers', 'is_active'), fn($q) => $q->where('is_active', true))
                    ->get(['slug', 'updated_at']);

                foreach ($offers as $o) {
                    $urls[] = [
                        'loc' => route('offers.show', $o->slug),
                        'lastmod' => optional($o->updated_at)->toAtomString(),
                        'freq' => 'weekly',
                        'prio' => '0.6',
                    ];
                }
            }

            // Custom pages (About, Terms, Privacy, etc.)
            CustomPage::query()
                ->select(['slug', 'updated_at'])
                ->orderBy('id')
                ->get()
                ->each(function ($page) use (&$urls) {
                    $urls[] = [
                        'loc' => route('page.show', $page->slug),
                        'lastmod' => optional($page->updated_at)->toAtomString(),
                        'freq' => 'monthly',
                        'prio' => '0.4',
                    ];
                });

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /account',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /search',
            'Disallow: /wishlist',
            'Disallow: /locations',
            'Disallow: /compare',
            'Disallow: /track-order',
            'Disallow: /feeds/',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
