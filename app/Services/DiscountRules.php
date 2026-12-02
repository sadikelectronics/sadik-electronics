<?php

namespace App\Services;

use App\Models\Product;

class DiscountRules
{
    /**
     * Discount per eligible cart line: [ line key => amount ].
     * Flat = amount per line, Percentage = % of the line. Never more than the line total.
     * With no products and no categories, a rule covers the whole cart only if $allowWholeCart.
     */
    public static function lineDiscounts($rule, array $lines, bool $allowWholeCart = true): array
    {
        $productIds = array_map('intval', (array) $rule->product_ids);
        $categoryIds = array_map('intval', (array) $rule->category_ids);
        $wholeCart = ! $productIds && ! $categoryIds;

        if ($wholeCart && ! $allowWholeCart) {
            return [];
        }

        $products = ($wholeCart || ! $categoryIds)
            ? collect()
            : Product::whereIn('id', array_column($lines, 'product_id'))->get()->keyBy('id');

        $out = [];

        foreach ($lines as $line) {
            $pid = (int) $line['product_id'];
            $lineTotal = (float) $line['subtotal'];

            $ok = $wholeCart || in_array($pid, $productIds, true);

            if (! $ok && $categoryIds && $products->has($pid)) {
                $ok = (bool) array_intersect($categoryIds, self::categoryIds($products->get($pid)));
            }

            if (! $ok || $lineTotal <= 0) {
                continue;
            }

            $off = $rule->type === 'percentage'
                ? $lineTotal * ((float) $rule->amount / 100)
                : (float) $rule->amount;

            $off = round(min($off, $lineTotal), 2);

            if ($off > 0) {
                $out[$line['key']] = $off;
            }
        }

        return $out;
    }

    private static function categoryIds(Product $product): array
    {
        $ids = [];

        if (method_exists($product, 'categories')) {
            $ids = $product->categories()->get()->pluck('id')->all();
        }

        foreach (['category_id', 'category_ids'] as $attr) {
            if ($value = $product->getAttribute($attr)) {
                $ids = array_merge($ids, (array) $value);
            }
        }

        return array_map('intval', array_unique($ids));
    }
}
