<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\ProductPrice;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest First',
        'oldest' => 'Oldest First',
        'name_asc' => 'Name A to Z',
        'name_desc' => 'Name Z to A',
        'price_desc' => 'Price High to Low',
        'price_asc' => 'Price Low to High',
    ];

    /** Header dropdown: JSON with matching products and categories. */
    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json(['products' => [], 'categories' => []]);
        }

        $products = $this->matching($q)
            ->with('variations')
            ->orderByRaw('products.name LIKE ? desc', ['%' . $this->escape($q) . '%'])
            ->orderByDesc('products.id')
            ->limit(10)
            ->get();

        $thumbs = ProductPrice::thumbs($products);

        $productRows = $products->map(function ($p) use ($thumbs) {
            $d = ProductPrice::display($p);

            return [
                'name' => $p->name,
                'url' => route('product.show', $p->slug),
                'image' => $thumbs[$p->id] ?? null,
                'price' => $d['price'],
                'regular' => $d['on_sale'] ? $d['regular'] : null,
            ];
        })->values();

        $categories = Category::with('logo')
            ->where('name', 'like', '%' . $this->escape($q) . '%')
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn($c) => [
                'name' => $c->name,
                'url' => route('category.show', $c->slug),
                'image' => $c->logo?->url,
            ])->values();

        return response()->json(['products' => $productRows, 'categories' => $categories]);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $price = ProductPrice::sql();

        $base = $q === '' ? Product::query()->whereRaw('1 = 0') : $this->matching($q);

        $bounds = (clone $base)->selectRaw("MAX($price) as max_p")->first();
        $minBound = 0;
        $maxBound = (int) ceil((float) ($bounds->max_p ?? 0));

        $brandIds = (clone $base)->whereNotNull('products.brand_id')->distinct()->pluck('products.brand_id');
        $brands = Brand::where('is_active', true)->whereIn('id', $brandIds)->orderBy('priority')->orderBy('name')->get();

        $selectedBrands = array_values(array_filter(array_map('intval', (array) $request->query('brand', []))));
        $priceMin = $request->filled('price_min') ? max(0, (float) $request->query('price_min')) : null;
        $priceMax = $request->filled('price_max') ? max(0, (float) $request->query('price_max')) : null;
        $sortChosen = array_key_exists((string) $request->query('sort'), self::SORTS);
        $sort = $sortChosen ? $request->query('sort') : null;

        $query = clone $base;

        if ($selectedBrands) {
            $query->whereIn('products.brand_id', $selectedBrands);
        }
        if ($priceMin !== null) {
            $query->whereRaw("($price) >= ?", [$priceMin]);
        }
        if ($priceMax !== null) {
            $query->whereRaw("($price) <= ?", [$priceMax]);
        }

        match ($sort) {
            'newest' => $query->orderByDesc('products.id'),
            'oldest' => $query->orderBy('products.id'),
            'name_asc' => $query->orderBy('products.name'),
            'name_desc' => $query->orderByDesc('products.name'),
            'price_desc' => $query->orderByRaw("($price) desc"),
            'price_asc' => $query->orderByRaw("($price) asc"),
            // No sort chosen: best match first (phrase in the name), then newest
            default => $query->orderByRaw('products.name LIKE ? desc', ['%' . $this->escape($q) . '%'])->orderByDesc('products.id'),
        };

        $with = ['variations'];
        if (method_exists(Product::class, 'reviews')) {
            $with[] = 'reviews';
        }

        $products = $query->with($with)->paginate(20)->withQueryString();

        $mediaIds = $products->getCollection()
            ->map(fn($p) => is_array($p->gallery) ? ($p->gallery[0] ?? null) : null)
            ->filter(fn($v) => is_numeric($v))
            ->unique()
            ->values();

        $media = $mediaIds->isEmpty() ? collect() : Media::whereIn('id', $mediaIds)->get()->keyBy('id');

        return view('search.index', [
            'q' => $q,
            'products' => $products,
            'media' => $media,
            'brands' => $brands,
            'selectedBrands' => $selectedBrands,
            'minBound' => $minBound,
            'maxBound' => $maxBound,
            'priceMin' => $priceMin !== null ? (int) $priceMin : $minBound,
            'priceMax' => $priceMax !== null ? (int) $priceMax : $maxBound,
            'sort' => $sort ?? 'newest',
            'sortChosen' => $sortChosen,
            'sorts' => self::SORTS,
            'filtered' => $selectedBrands || $priceMin !== null || $priceMax !== null,
        ]);
    }

    /** Every word must appear in the product name or its brand name. */
    private function matching(string $q): Builder
    {
        $query = Product::query()->where('products.status', '!=', 'draft');

        foreach (preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $like = '%' . $this->escape($word) . '%';

            $query->where(function ($w) use ($like) {
                $w->where('products.name', 'like', $like);

                if (method_exists(Product::class, 'brand')) {
                    $w->orWhereHas('brand', fn($b) => $b->where('name', 'like', $like));
                }
            });
        }

        return $query;
    }

    private function escape(string $value): string
    {
        return addcslashes($value, '%_\\');
    }
}
