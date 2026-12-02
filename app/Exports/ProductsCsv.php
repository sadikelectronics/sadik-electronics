<?php

namespace App\Exports;

use App\Models\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductsCsv
{
    public static function download(array $data): StreamedResponse
    {
        $status = $data['status'] ?? 'all';
        $category = $data['category'] ?? null;
        $brand = $data['brand'] ?? null;
        $stock = $data['stock'] ?? null; // null = all, 'in', 'out'

        $query = Product::query()
            ->with(['brand', 'categories', 'variations'])
            ->when($status === 'published', fn ($q) => $q->where('status', '!=', 'draft'))
            ->when($status === 'draft', fn ($q) => $q->where('status', 'draft'))
            ->when(filled($brand), fn ($q) => $q->where('brand_id', $brand))
            ->when(filled($category), fn ($q) => $q->whereHas('categories', fn ($c) => $c->where('categories.id', $category)));

        $name = 'products-'.now('Asia/Dhaka')->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query, $stock) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads Bangla correctly

            self::put($out, [
                'Product ID',
                'Name',
                'Brand',
                'Categories',
                'Status',
                'Variation',
                'Regular price',
                'Sale price',
                'Stock status',
                'Stock count',
            ]);

            foreach ($query->lazyById(200) as $p) {
                $common = [
                    $p->id,
                    $p->name,
                    $p->brand?->name,
                    $p->categories->pluck('name')->implode(', '),
                    ucfirst((string) $p->status),
                ];

                // Variable products: one row per variation. Simple products: one row.
                $rows = $p->variations->isNotEmpty()
                    ? $p->variations->map(fn ($v) => [
                        'label' => $v->label ?: $v->color_name,
                        'regular' => $v->regular_price,
                        'sale' => $v->sale_price,
                        'stock_status' => $v->stock_status,
                        'stock_count' => $v->stock_count,
                    ])
                    : collect([
                        [
                            'label' => '',
                            'regular' => $p->regular_price,
                            'sale' => $p->sale_price,
                            'stock_status' => $p->stock_status,
                            'stock_count' => $p->stock_count,
                        ],
                    ]);

                foreach ($rows as $r) {
                    $isOut = str_contains(strtolower((string) $r['stock_status']), 'out');

                    // Stock filter works on each variation, not on the whole product.
                    if (($stock === 'in' && $isOut) || ($stock === 'out' && ! $isOut)) {
                        continue;
                    }

                    self::put($out, array_merge($common, [
                        $r['label'],
                        self::money($r['regular']),
                        self::money($r['sale']),
                        $isOut ? 'Out of stock' : 'In stock',
                        (int) $r['stock_count'],
                    ]));
                }
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private static function money($value): float|string
    {
        return $value === null ? '' : (float) $value;
    }

    /** One CSV line. Text that looks like a spreadsheet formula gets a leading apostrophe. */
    private static function put($out, array $row): void
    {
        $row = array_map(
            fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v,
            $row
        );

        fputcsv($out, $row, ',', '"', '');
    }
}
