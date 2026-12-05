<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EmiBank;
use App\Models\InstallationOption;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Review;
use App\Models\RewardSetting;
use App\Models\SiteSetting;
use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::with(['brand', 'categories', 'variations.image', 'image'])
            ->where('slug', $slug)
            ->where('status', '!=', 'draft')   // only published products are visible
            ->firstOrFail();

        // Gallery: ordered media urls. The first one is the main image.
        $ids = collect($product->gallery ?? [])
            ->map(fn ($g) => is_array($g) ? ($g['id'] ?? null) : $g)
            ->filter()
            ->values();

        $media = Media::whereIn('id', $ids)->get()->keyBy('id');

        $images = $ids->map(fn ($id) => $media->get($id)?->url)->filter()->values();

        // Smaller WebP copies for the page itself (the originals above stay for SEO tags)
        $imagesMain = $ids->map(fn ($id) => ($m = $media->get($id)) ? ImageVariants::url($m, 1000) : null)->filter()->values();
        $imagesThumb = $ids->map(fn ($id) => ($m = $media->get($id)) ? ImageVariants::url($m, 600) : null)->filter()->values();

        if ($images->isEmpty() && $product->image) {
            $images = collect([$product->image->url]);
            $imagesMain = collect([ImageVariants::url($product->image, 1000)]);
            $imagesThumb = collect([ImageVariants::url($product->image, 600)]);
        }

        // Breadcrumb: the rows saved in the product form come first.
        // If there are none, build Home > parent > child from the product's category.
        $crumbs = collect($product->breadcrumbs ?? [])
            ->filter(fn ($b) => ! empty($b['label']))
            ->map(fn ($b) => ['label' => $b['label'], 'url' => $b['url'] ?? null])
            ->values();

        if ($crumbs->isEmpty() && $product->categories->isNotEmpty()) {
            $all = Category::all()->keyBy('id');

            $trailFor = function ($category) use ($all) {
                $trail = [];
                $seen = [];

                while ($category && ! in_array($category->id, $seen, true)) {
                    array_unshift($trail, $category);
                    $seen[] = $category->id;
                    $category = $category->parent_id ? $all->get($category->parent_id) : null;
                }

                return $trail;
            };

            $best = $product->categories
                ->map(fn ($c) => $trailFor($c))
                ->sortByDesc(fn ($trail) => count($trail))
                ->first();

            foreach ($best as $category) {
                $crumbs->push(['label' => $category->name, 'url' => '/category/'.$category->slug]);
            }
        }

        // Price / stock: the default variation for variable products, else the product itself.
        $default = $product->variations->firstWhere('is_default', true) ?? $product->variations->first();
        $source = $default ?: $product;

        $perPoint = max(1, (int) RewardSetting::current()->purchase_per_point);

        $regular = (float) ($source->regular_price ?? $product->regular_price);
        $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
        $onSale = $sale !== null && $sale > 0 && $sale < $regular;
        $price = $onSale ? $sale : $regular;
        $discount = $onSale && $regular > 0 ? (int) round(($regular - $sale) / $regular * 100) : 0;
        $inStock = ! str_contains(strtolower((string) $source->stock_status), 'out');
        $points = (int) floor($price / $perPoint);

        // Variation options (color circles, storage buttons ...)
        [$optionGroups, $variationRows] = $this->buildVariations($product, $perPoint);

        // ----- Approved reviews: summary + list -----
        $counts = $product->reviews()
            ->where('status', 'approved')
            ->selectRaw('rating, COUNT(*) as c')
            ->groupBy('rating')
            ->pluck('c', 'rating');

        $ratingCounts = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($s) => [$s => (int) ($counts[$s] ?? 0)]);
        $reviewCount = (int) $ratingCounts->sum();
        $avgRating = $reviewCount
            ? round($ratingCounts->map(fn ($c, $s) => $c * $s)->sum() / $reviewCount, 1)
            : 0;
        $positive = $reviewCount ? (int) round(($ratingCounts[5] + $ratingCounts[4]) / $reviewCount * 100) : 0;

        $reviews = $product->reviews()
            ->where('status', 'approved')
            ->latest()
            ->latest('id')
            ->limit(50)
            ->get();

        $reviewMedia = Media::whereIn('id', $reviews->flatMap(fn ($r) => $r->images ?? [])->unique()->all())
            ->get()
            ->keyBy('id');

        // ----- Can this visitor write a review? -----
        // guest | not_delivered | done | ok
        $customer = Auth::guard('customer')->user();
        $reviewState = 'guest';
        $reviewItemId = null;

        if ($customer) {
            $deliveredIds = $customer->orders()->where('status', 'delivered')->pluck('id');

            $itemIds = OrderItem::where('product_id', $product->id)
                ->whereIn('order_id', $deliveredIds)
                ->pluck('id');

            if ($itemIds->isEmpty()) {
                $reviewState = 'not_delivered';
            } else {
                $reviewedIds = Review::whereIn('order_item_id', $itemIds)->pluck('order_item_id');
                $open = $itemIds->diff($reviewedIds)->first();

                if ($open) {
                    $reviewState = 'ok';
                    $reviewItemId = $open;
                } else {
                    $reviewState = 'done';
                }
            }
        }

        // EMI banks (A to Z) that have at least one plan.
        $emiBanks = EmiBank::active()->has('plans')->with(['plans', 'logo'])->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'logo' => $b->logo?->url,
                'plans' => $b->plans->map(fn ($p) => [
                    'months' => (int) $p->months,
                    'rate' => (float) $p->interest_percent,
                ])->values()->all(),
            ])->values()->all();

        $site = SiteSetting::current();

        // Installation options ticked in this product's "Installation Charge" tab.
        $installOptions = collect($product->installation_charges ?? [])
            ->filter(fn ($row) => ! empty($row['enabled']) && is_numeric($row['charge'] ?? null))
            ->map(fn ($row, $id) => ['id' => (int) $id, 'charge' => (float) $row['charge']])
            ->values();

        $installNames = InstallationOption::whereIn('id', $installOptions->pluck('id'))->pluck('name', 'id');

        $installOptions = $installOptions
            ->filter(fn ($o) => $installNames->has($o['id']))
            ->map(fn ($o) => $o + ['name' => $installNames[$o['id']]])
            ->values();

        // ----- More to look at: related products + recently viewed -----
        // Recently viewed = product ids remembered in the visitor's session (newest first, max 12).
        $recentIds = collect(session('recent_products', []))
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === $product->id)
            ->values();

        session(['recent_products' => collect([$product->id])->merge($recentIds)->unique()->take(12)->values()->all()]);

        $related = $this->relatedProducts($product);
        $recent = $this->recentProducts($recentIds);
        $cardMedia = $this->cardMedia($related->merge($recent));

        return view('product.show', [
            'product' => $product,
            'images' => $images,
            'crumbs' => $crumbs,
            'installOptions' => $installOptions,
            'regular' => $regular,
            'price' => $price,
            'onSale' => $onSale,
            'discount' => $discount,
            'inStock' => $inStock,
            'points' => $points,
            'optionGroups' => $optionGroups,
            'variationRows' => $variationRows,
            'bundle' => $this->frequentlyBought($product),
            'defaultVariationId' => $default?->id,
            'reviewCount' => $reviewCount,
            'avgRating' => $avgRating,
            'positive' => $positive,
            'ratingCounts' => $ratingCounts,
            'reviews' => $reviews,
            'reviewMedia' => $reviewMedia,
            'imagesMain' => $imagesMain,
            'imagesThumb' => $imagesThumb,
            'reviewState' => $reviewState,
            'reviewItemId' => $reviewItemId,
            'customer' => $customer,
            'banner' => $site->mediaUrl($site->product_banner),
            'bannerLink' => $site->product_banner_link,
            'emiBanks' => $emiBanks,
            'related' => $related,
            'recent' => $recent,
            'cardMedia' => $cardMedia,
        ]);
    }

    /**
     * Up to 5 products for the sidebar: picked in the admin first,
     * then bought together in orders, then the same category.
     *
     * @return array<int,array>
     */

    /** Up to 8 other published products from the same categories (in stock first, newest first). */
    private function relatedProducts(Product $product, int $limit = 8): Collection
    {
        $categoryIds = $product->categories->pluck('id');

        if ($categoryIds->isEmpty()) {
            return new Collection;
        }

        return Product::with(['variations', 'image', 'reviews' => fn ($q) => $q->where('status', 'approved')])
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds))
            ->where('id', '!=', $product->id)
            ->where('status', '!=', 'draft')
            ->latest('id')
            ->limit(24)
            ->get()
            ->sortBy(fn ($p) => str_contains(strtolower((string) $p->stock_status), 'out') ? 1 : 0)
            ->take($limit)
            ->values();
    }

    /** The visitor's recently viewed products, newest first. */
    private function recentProducts($ids, int $limit = 8): Collection
    {
        $ids = $ids->take($limit);

        if ($ids->isEmpty()) {
            return new Collection;
        }

        return Product::with(['variations', 'image', 'reviews' => fn ($q) => $q->where('status', 'approved')])
            ->whereIn('id', $ids)
            ->where('status', '!=', 'draft')
            ->get()
            ->sortBy(fn ($p) => $ids->search($p->id))
            ->values();
    }

    /** Photos the product card needs (first two of each product), keyed by media id. */
    private function cardMedia($products)
    {
        $ids = $products
            ->flatMap(fn ($p) => array_slice(is_array($p->gallery) ? $p->gallery : [], 0, 2))
            ->map(fn ($g) => is_array($g) ? ($g['id'] ?? null) : $g)
            ->filter(fn ($id) => is_numeric($id))
            ->unique()
            ->values();

        return Media::whereIn('id', $ids)->get()->keyBy('id');
    }

    private function frequentlyBought(Product $product, int $limit = 5): array
    {
        // 1. Picked by hand in the admin (shown first)
        $ids = collect($product->frequent_product_ids ?? [])->map(fn ($id) => (int) $id);

        // 2. Bought together with this product in the same orders
        $orderIds = OrderItem::where('product_id', $product->id)->pluck('order_id');

        if ($orderIds->isNotEmpty()) {
            $ids = $ids->merge(
                OrderItem::whereIn('order_id', $orderIds)
                    ->whereNotNull('product_id')
                    ->where('product_id', '!=', $product->id)
                    ->selectRaw('product_id, COUNT(*) as c')
                    ->groupBy('product_id')
                    ->orderByDesc('c')
                    ->limit(20)
                    ->pluck('product_id')
            );
        }

        // 3. Same category
        $categoryIds = $product->categories->pluck('id');

        if ($categoryIds->isNotEmpty()) {
            $ids = $ids->merge(
                Product::whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds))
                    ->where('id', '!=', $product->id)
                    ->latest()
                    ->limit(20)
                    ->pluck('id')
            );
        }

        $ids = $ids->map(fn ($i) => (int) $i)
            ->filter()
            ->reject(fn ($i) => $i === $product->id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return [];
        }

        // Only published products, keeping the priority order above.
        $products = Product::with(['variations', 'image'])
            ->whereIn('id', $ids)
            ->where('status', '!=', 'draft')
            ->get()
            ->keyBy('id');

        $ordered = $ids->map(fn ($id) => $products->get($id))->filter()->take($limit)->values();

        if ($ordered->isEmpty()) {
            return [];
        }

        // Card image: first gallery photo, else the product image.
        $firstIds = $ordered->map(function ($p) {
            $g = collect($p->gallery ?? [])->first();

            return is_array($g) ? ($g['id'] ?? null) : $g;
        });

        $mediaMap = Media::whereIn('id', $firstIds->filter()->all())->get()->keyBy('id');

        $ratings = Review::whereIn('product_id', $ordered->pluck('id'))
            ->where('status', 'approved')
            ->selectRaw('product_id, AVG(rating) as a, COUNT(*) as c')
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        return $ordered->map(function ($p, $i) use ($ratings, $firstIds, $mediaMap) {
            $default = $p->variations->firstWhere('is_default', true) ?? $p->variations->first();
            $source = $default ?: $p;

            $regular = (float) ($source->regular_price ?? $p->regular_price);
            $sale = $source->sale_price !== null ? (float) $source->sale_price : null;
            $onSale = $sale !== null && $sale > 0 && $sale < $regular;
            $rating = $ratings->get($p->id);

            $image = ($firstIds[$i] ? $mediaMap->get($firstIds[$i])?->url : null) ?: $p->image?->url;

            return [
                'id' => $p->id,
                'variation_id' => $default?->id ?? 0,
                'in_stock' => ! str_contains(strtolower((string) $source->stock_status), 'out'),
                'name' => $p->name,
                'url' => route('product.show', $p->slug),
                'image' => $image,
                'price' => $onSale ? $sale : $regular,
                'regular' => $regular,
                'onSale' => $onSale,
                'discount' => $onSale && $regular > 0 ? (int) round(($regular - $sale) / $regular * 100) : 0,
                'rating' => $rating ? round((float) $rating->a, 1) : 0,
                'reviews' => $rating ? (int) $rating->c : 0,
            ];
        })->all();
    }

    /**
     * Turns the product's variations into option groups (Color, Storage ...)
     * and one data row per variation for the picker script.
     *
     * @return array{0: array<int,array>, 1: array<int,array>}
     */
    private function buildVariations(Product $product, int $perPoint): array
    {
        if ($product->variations->isEmpty()) {
            return [[], []];
        }

        // value id => [attribute name, value text]
        $terms = [];
        foreach (ProductAttribute::with('values')->get() as $attribute) {
            foreach ($attribute->values as $value) {
                $terms[$value->id] = [
                    'attr' => (string) $attribute->name,
                    'value' => (string) ($value->value ?? $value->name ?? $value->label ?? ('#'.$value->id)),
                ];
            }
        }

        $hasColor = $product->variations->contains(fn ($v) => filled($v->color_code));
        $isColorAttribute = fn ($name) => in_array(strtolower(trim($name)), ['color', 'colour'], true);

        $groups = [];
        $rows = [];

        foreach ($product->variations as $v) {
            $combo = [];

            // Color comes from the variation's own color name / code.
            if ($hasColor && filled($v->color_code)) {
                $name = (string) ($v->color_name ?: $v->color_code);
                $code = preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $v->color_code) ? $v->color_code : '#9CA3AF';

                $groups['Color'] ??= ['label' => 'Color', 'type' => 'color', 'options' => []];
                $groups['Color']['options'][$name] = ['value' => $name, 'code' => $code];
                $combo['Color'] = $name;
            }

            // Other options come from the attribute values chosen for the variation.
            foreach ((array) $v->term_ids as $termId) {
                $term = $terms[$termId] ?? null;

                if (! $term || ($hasColor && $isColorAttribute($term['attr']))) {
                    continue;
                }

                $groups[$term['attr']] ??= ['label' => $term['attr'], 'type' => 'text', 'options' => []];
                $groups[$term['attr']]['options'][$term['value']] = ['value' => $term['value'], 'code' => null];
                $combo[$term['attr']] = $term['value'];
            }

            // No color and no other option: this variation has nothing to pick, so skip it.
            if (empty($combo)) {
                continue;
            }

            $regular = (float) ($v->regular_price ?? $product->regular_price);
            $sale = $v->sale_price !== null ? (float) $v->sale_price : null;
            $onSale = $sale !== null && $sale > 0 && $sale < $regular;
            $price = $onSale ? $sale : $regular;

            $rows[] = [
                'id' => $v->id,
                'combo' => $combo,
                'price' => $price,
                'regular' => $regular,
                'onSale' => $onSale,
                'discount' => $onSale && $regular > 0 ? (int) round(($regular - $sale) / $regular * 100) : 0,
                'inStock' => ! str_contains(strtolower((string) $v->stock_status), 'out'),
                'points' => (int) floor($price / $perPoint),
                'image' => ImageVariants::url($v->image, 1000),
            ];
        }

        $optionGroups = collect($groups)
            ->map(fn ($g) => ['label' => $g['label'], 'type' => $g['type'], 'options' => array_values($g['options'])])
            ->values()
            ->all();

        return [$optionGroups, $rows];
    }
}
