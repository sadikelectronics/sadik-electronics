<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CategoryController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest First',
        'oldest' => 'Oldest First',
        'name_asc' => 'Name A to Z',
        'name_desc' => 'Name Z to A',
        'price_desc' => 'Price High to Low',
        'price_asc' => 'Price Low to High',
    ];

    public function show(Request $request, string $slug)
    {
        $category = Category::with(['banner', 'parent'])->where('slug', $slug)->firstOrFail();

        $ids = array_merge([$category->id], $category->descendantIds());
        $price = $this->priceExpr();

        // All products of this category (and its sub-categories), before filters
        $base = $this->inCategories(Product::query()->where('products.status', '!=', 'draft'), $ids);

        // Price range for the slider (always starts at 0)
        $bounds = (clone $base)
            ->selectRaw("MAX($price) as max_p")
            ->first();

        $minBound = 0;
        $maxBound = (int) ceil((float) ($bounds->max_p ?? 0));

        // Brands that actually have products here
        $brandIds = (clone $base)->whereNotNull('products.brand_id')->distinct()->pluck('products.brand_id');
        $brands = Brand::where('is_active', true)->whereIn('id', $brandIds)->orderBy('priority')->orderBy('name')->get();

        // Filters from the URL
        $selectedBrands = array_values(array_filter(array_map('intval', (array) $request->query('brand', []))));
        $priceMin = $request->filled('price_min') ? max(0, (float) $request->query('price_min')) : null;
        $priceMax = $request->filled('price_max') ? max(0, (float) $request->query('price_max')) : null;
        $sortChosen = array_key_exists((string) $request->query('sort'), self::SORTS);
        $sort = $sortChosen ? $request->query('sort') : 'newest';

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
            'oldest' => $query->orderBy('products.id'),
            'name_asc' => $query->orderBy('products.name'),
            'name_desc' => $query->orderByDesc('products.name'),
            'price_desc' => $query->orderByRaw("($price) desc"),
            'price_asc' => $query->orderByRaw("($price) asc"),
            default => $query->orderByDesc('products.id'),
        };

        $with = ['variations', 'brand'];
        if (method_exists(Product::class, 'reviews')) {
            $with[] = 'reviews';
        }

        $products = $query->with($with)->paginate(20)->withQueryString();

        $mediaIds = $products->getCollection()
            ->map(fn ($p) => is_array($p->gallery) ? ($p->gallery[0] ?? null) : null)
            ->filter(fn ($v) => is_numeric($v))
            ->unique()
            ->values();

        $media = $mediaIds->isEmpty() ? collect() : Media::whereIn('id', $mediaIds)->get()->keyBy('id');

        return view('category.show', [
            'category' => $category,
            'products' => $products,
            'media' => $media,
            'brands' => $brands,
            'selectedBrands' => $selectedBrands,
            'minBound' => $minBound,
            'maxBound' => $maxBound,
            'priceMin' => $priceMin !== null ? (int) $priceMin : $minBound,
            'priceMax' => $priceMax !== null ? (int) $priceMax : $maxBound,
            'sort' => $sort,
            'sortChosen' => $sortChosen,
            'sorts' => self::SORTS,
            'filtered' => $selectedBrands || $priceMin !== null || $priceMax !== null,
        ]);
    }

    /**
     * The price a customer actually pays, as SQL: the product's own price, or the cheapest
     * variation when the product itself has no price (variable products).
     */
    private function priceExpr(): string
    {
        static $expr = null;

        if ($expr !== null) {
            return $expr;
        }

        $own = 'CASE WHEN products.sale_price IS NOT NULL AND products.sale_price > 0 AND products.sale_price < products.regular_price THEN products.sale_price ELSE products.regular_price END';

        if (! method_exists(Product::class, 'variations')) {
            return $expr = $own;
        }

        $rel = (new Product)->variations();
        $table = $rel->getRelated()->getTable();
        $fk = $rel->getForeignKeyName();

        $cheapest = "(SELECT MIN(CASE WHEN pv.sale_price IS NOT NULL AND pv.sale_price > 0 AND pv.sale_price < pv.regular_price THEN pv.sale_price ELSE pv.regular_price END) FROM `{$table}` pv WHERE pv.`{$fk}` = products.id AND pv.regular_price > 0)";

        return $expr = "CASE WHEN products.regular_price IS NOT NULL AND products.regular_price > 0 THEN ({$own}) ELSE COALESCE({$cheapest}, 0) END";
    }

    /** Products that belong to any of the given categories, whichever way the product stores them. */
    private function inCategories(Builder $query, array $ids): Builder
    {
        if (method_exists(Product::class, 'categories')) {
            return $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $ids));
        }

        if (Schema::hasColumn('products', 'category_id')) {
            return $query->whereIn('products.category_id', $ids);
        }

        return $query->where(function ($q) use ($ids) {
            foreach ($ids as $id) {
                $q->orWhereJsonContains('products.category_ids', $id)
                    ->orWhereJsonContains('products.category_ids', (string) $id);
            }
        });
    }
}
