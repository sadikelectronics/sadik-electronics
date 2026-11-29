<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductHistory extends Model
{
    protected $fillable = ['product_id', 'user_id', 'action', 'meta'];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function log(Product $product, string $action, array $changes = []): void
    {
        static::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'meta' => $changes ? ['changes' => $changes] : null,
        ]);
    }

    /** The newest rows for the "Product history" box. */
    public static function timeline(?Product $product, int $limit = 3): array
    {
        if (! $product?->exists) {
            return [];
        }

        $rows = static::where('product_id', $product->id)
            ->orderByDesc('created_at')->orderByDesc('id')
            ->limit($limit)->get();

        $names = User::whereIn('id', $rows->pluck('user_id')->filter()->unique())->pluck('name', 'id');

        return $rows->map(function ($h) use ($names) {
            $lines = array_values((array) ($h->meta['changes'] ?? []));

            if (count($lines) > 6) {
                $extra = count($lines) - 6;
                $lines = array_slice($lines, 0, 6);
                $lines[] = '+ ' . $extra . ' more change' . ($extra > 1 ? 's' : '');
            }

            return [
                'action' => $h->action,
                'lines' => $lines,
                'by' => $h->user_id ? ($names[$h->user_id] ?? 'Staff') : 'System',
                'at' => $h->created_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A'),
            ];
        })->all();
    }

    private static function money(mixed $v): string
    {
        return filled($v) ? '৳' . number_format((float) $v) : 'None';
    }

    private static function text(mixed $v): string
    {
        return filled($v) ? (string) $v : 'None';
    }

    /** How the product looks right now (compared before and after a save). */
    public static function snapshot(Product $p): array
    {
        $status = ['draft' => 'Draft', 'published' => 'Publish'];
        $type = ['simple' => 'Simple', 'variable' => 'Variable'];
        $stock = ['in_stock' => 'In Stock', 'out_of_stock' => 'Out of Stock'];

        return [
            'fields' => [
                'Name' => static::text($p->name),
                'Slug' => static::text($p->slug),
                'Brand' => static::text($p->brand_id ? Brand::find($p->brand_id)?->name : null),
                'Sold by' => static::text($p->sold_by),
                'Product type' => $type[$p->product_type] ?? static::text($p->product_type),
                'Status' => $status[$p->status] ?? static::text($p->status),
                'Regular price' => static::money($p->regular_price),
                'Sale price' => static::money($p->sale_price),
                'SKU' => static::text($p->sku),
                'Stock status' => $stock[$p->stock_status] ?? static::text($p->stock_status),
                'Stock' => static::text($p->stock_count),
                'YouTube URL' => static::text($p->youtube_url),
                'Categories' => static::text($p->categories()->orderBy('name')->pluck('name')->implode(', ')),
            ],
            'flags' => [
                'Description' => md5((string) $p->description),
                'Warranty description' => md5((string) $p->warranty_description),
                'SEO' => md5($p->seo_title . '|' . $p->seo_description),
                'Gallery' => md5(json_encode($p->gallery)),
                'Breadcrumbs' => md5(json_encode($p->breadcrumbs)),
                'Delivery charges' => md5(json_encode($p->delivery_charges)),
                'Installation charges' => md5(json_encode($p->installation_charges)),
                'Frequently bought together' => md5(json_encode($p->frequent_product_ids)),
            ],
            'variations' => $p->variations()->get()->mapWithKeys(fn ($v) => [$v->id => [
                'label' => (string) ($v->label ?: ('#' . $v->id)),
                'Regular price' => static::money($v->regular_price),
                'Sale price' => static::money($v->sale_price),
                'Stock status' => $stock[$v->stock_status] ?? static::text($v->stock_status),
                'Stock' => static::text($v->stock_count),
                'SKU' => static::text($v->sku),
            ]])->all(),
        ];
    }

    /** Human-readable list of what changed between two snapshots. */
    public static function diff(array $old, array $new): array
    {
        $changes = [];

        foreach ($new['fields'] as $name => $value) {
            if (($old['fields'][$name] ?? null) !== $value) {
                $changes[] = $name . ': ' . ($old['fields'][$name] ?? 'None') . ' → ' . $value;
            }
        }

        foreach ($new['flags'] as $name => $hash) {
            if (($old['flags'][$name] ?? null) !== $hash) {
                $changes[] = $name . ' updated';
            }
        }

        foreach ($old['variations'] as $id => $was) {
            if (! isset($new['variations'][$id])) {
                $changes[] = 'Variation removed: ' . $was['label'];
            }
        }

        foreach ($new['variations'] as $id => $now) {
            $was = $old['variations'][$id] ?? null;

            if (! $was) {
                $changes[] = 'Variation added: ' . $now['label'];
                continue;
            }

            foreach (['Regular price', 'Sale price', 'Stock status', 'Stock', 'SKU'] as $key) {
                if ($was[$key] !== $now[$key]) {
                    $changes[] = $now['label'] . ' ' . strtolower($key) . ': ' . $was[$key] . ' → ' . $now[$key];
                }
            }
        }

        return $changes;
    }
}
