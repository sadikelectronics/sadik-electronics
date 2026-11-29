<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Awcodes\Curator\Models\Media;
use Generator;
use Illuminate\Support\Str;

class ProductFeedService
{
    /** Products left out of the feed, with the reason: [['id'=>1,'name'=>'..','reason'=>'..'], ...] */
    public array $skipped = [];

    private array $categories = [];

    public function __construct()
    {
        $this->categories = Category::get(['id', 'name', 'parent_id'])->keyBy('id')->all();
    }

    /** Store address, e.g. https://sadikelectronics.com (taken from the product route). */
    public function baseUrl(): string
    {
        return Str::before(route('product.show', 'x'), '/product/');
    }

    /** One clean array per published product. */
    public function items(): Generator
    {
        $lastId = 0;

        while (true) {
            $chunk = Product::with(['variations', 'brand', 'categories', 'image'])
                ->where('status', 'published')
                ->where('id', '>', $lastId)
                ->orderBy('id')
                ->limit(200)
                ->get();

            if ($chunk->isEmpty()) {
                break;
            }

            $media = $this->media($chunk);

            foreach ($chunk as $p) {
                $item = $this->item($p, $media);
                if ($item) {
                    yield $item;
                }
            }

            $lastId = $chunk->last()->id;
        }
    }

    private function item(Product $p, $media): ?array
    {
        // Same price rules as the product page.
        $default = $p->variations->firstWhere('is_default', true) ?? $p->variations->first();
        $source = $default ?: $p;

        $regular = (float) ($source->regular_price ?? $p->regular_price);
        $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
        $onSale = $sale !== null && $sale > 0 && $sale < $regular;

        // Images: gallery in order, else the old single image.
        $urls = collect($p->gallery ?? [])
            ->map(fn($g) => is_array($g) ? ($g['id'] ?? null) : $g)
            ->filter()
            ->map(fn($id) => $media->get($id)?->url)
            ->filter()
            ->values();

        if ($urls->isEmpty() && $p->image?->url) {
            $urls = collect([$p->image->url]);
        }

        $urls = $urls->map(fn($u) => $this->absolute($u))->values();

        $brand = trim((string) $p->brand?->name);

        // Required fields. A product missing one is left out so the platform does not reject the whole file.
        if ($regular <= 0) {
            return $this->skip($p, 'price is 0');
        }
        if ($urls->isEmpty()) {
            return $this->skip($p, 'no image');
        }
        if ($brand === '') {
            return $this->skip($p, 'no brand');
        }

        // In stock when the product, or any variation of it, is not "out of stock".
        $inStock = $p->variations->isNotEmpty()
            ? $p->variations->contains(fn($v) => ! str_contains(strtolower((string) $v->stock_status), 'out'))
            : ! str_contains(strtolower((string) $p->stock_status), 'out');

        return [
            'id' => (string) $p->id,
            'title' => Str::limit($this->clean($p->name), 150, ''),
            'description' => $this->description($p),
            'link' => route('product.show', $p->slug),
            'image_link' => $urls->first(),
            'additional_images' => $urls->slice(1, 9)->values()->all(),
            'price' => $this->money($regular),
            'sale_price' => $onSale ? $this->money($sale) : null,
            'availability' => $inStock ? 'in stock' : 'out of stock',
            'condition' => 'new',
            'brand' => $brand,
            'product_type' => $this->productType($p),
        ];
    }

    private function skip(Product $p, string $reason): null
    {
        $this->skipped[] = ['id' => $p->id, 'name' => $p->name, 'reason' => $reason];

        return null;
    }

    private function money(float $n): string
    {
        return number_format($n, 2, '.', '') . ' BDT';
    }

    /** Plain text, max 5000 characters; falls back to the product name. */
    private function description(Product $p): string
    {
        $html = (string) $p->description;
        $html = preg_replace('~</(p|li|h[1-6]|tr|div)>|<br\s*/?>~i', ' ', $html);
        $text = $this->clean(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return Str::limit($text !== '' ? $text : $this->clean($p->name), 5000, '');
    }

    /** One line of text with no control characters (they break XML). */
    private function clean(?string $s): string
    {
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', (string) $s);

        return trim(preg_replace('/\s+/u', ' ', $s));
    }

    /** "Parent > Child" of the first category. */
    private function productType(Product $p): ?string
    {
        $cat = $p->categories->sortBy('id')->first();
        if (! $cat) {
            return null;
        }

        $parent = $cat->parent_id ? ($this->categories[$cat->parent_id] ?? null) : null;

        return $parent ? $parent->name . ' > ' . $cat->name : $cat->name;
    }

    private function media($products)
    {
        $ids = $products->flatMap(fn($p) => collect($p->gallery ?? [])
            ->map(fn($g) => is_array($g) ? ($g['id'] ?? null) : $g))
            ->filter()->unique()->all();

        return Media::whereIn('id', $ids)->get()->keyBy('id');
    }

    private function absolute(string $url): string
    {
        return preg_match('~^https?://~i', $url) ? $url : rtrim(config('app.url'), '/') . '/' . ltrim($url, '/');
    }
}