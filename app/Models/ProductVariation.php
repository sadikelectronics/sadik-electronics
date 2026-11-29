<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariation extends Model
{
    protected $fillable = [
        'product_id',
        'label',
        'term_ids',
        'sku',
        'regular_price',
        'sale_price',
        'stock_status',
        'stock_count',
        'image_id',
        'is_default',
        'color_name',
        'color_code',
    ];

    protected function casts(): array
    {
        return [
            'term_ids' => 'array',
            'is_default' => 'boolean',
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
