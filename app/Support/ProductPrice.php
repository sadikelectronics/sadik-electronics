<?php

namespace App\Support;

use App\Models\Product;
use Awcodes\Curator\Models\Media;
use Illuminate\Support\Collection;

class ProductPrice
{
    /** SQL for the price a customer pays: own price, or cheapest variation for variable products. */
    public static function sql(): string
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

    /** [price, regular, on_sale] for a product (variations must be loaded). */
    public static function display(Product $p): array
    {
        $regular = (float) $p->regular_price;
        $sale = $p->sale_price !== null ? (float) $p->sale_price : null;

        if ($regular <= 0 && $p->relationLoaded('variations') && $p->variations->count()) {
            $regular = (float) $p->variations->min('regular_price');
            $minSale = $p->variations->filter(fn ($v) => $v->sale_price !== null && $v->sale_price > 0)->min('sale_price');
            $sale = $minSale !== null ? (float) $minSale : null;
        }

        $onSale = $sale !== null && $sale > 0 && $sale < $regular;

        return [
            'price' => $onSale ? $sale : $regular,
            'regular' => $regular,
            'on_sale' => $onSale,
        ];
    }

    /** [product id => thumbnail url], loaded with a single query. */
    public static function thumbs(Collection $products): array
    {
        $first = $products->mapWithKeys(fn ($p) => [$p->id => is_array($p->gallery) ? ($p->gallery[0] ?? null) : null]);

        $mediaIds = $first->filter(fn ($v) => is_numeric($v))->unique()->values();
        $media = $mediaIds->isEmpty() ? collect() : Media::whereIn('id', $mediaIds)->get()->keyBy('id');

        return $first->map(function ($v) use ($media) {
            if (is_numeric($v)) {
                return $media[$v]->url ?? null;
            }

            return is_string($v) && $v !== '' ? $v : null;
        })->all();
    }
}
