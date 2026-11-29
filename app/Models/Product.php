<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'brand_id',
        'sold_by',
        'name',
        'slug',
        'youtube_url',
        'breadcrumbs',
        'product_type',
        'regular_price',
        'sale_price',
        'sku',
        'stock_status',
        'stock_count',
        'description',
        'seo_title',
        'seo_description',
        'warranty_description',
        'image_id',
        'attribute_terms',
        'gallery',
        'delivery_charges',
        'installation_charges',
        'status',
        'specification_template_id',
        'specifications',
        'gtin',
        'mpn',
        'item_condition',
        'google_product_category',
        'shipping_weight',
    ];

    protected function casts(): array
    {
        return [
            'breadcrumbs' => 'array',
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'gallery' => 'array',
            'attribute_terms' => 'array',
            'delivery_charges' => 'array',
            'installation_charges' => 'array',
            'frequent_product_ids' => 'array',
            'specifications' => 'array',
        ];
    }

    public function mainImage(): ?Media
    {
        $first = collect($this->gallery ?? [])->first();
        $id = is_array($first) ? ($first['id'] ?? null) : $first;

        return $id ? Media::find($id) : $this->image;
    }

    public function variations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function reviews(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Review::class);
    }
    public function histories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductHistory::class);
    }
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function specificationTemplate(): BelongsTo
    {
        return $this->belongsTo(SpecificationTemplate::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
