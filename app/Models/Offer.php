<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Offer extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'slug',
        'sort',
        'status',
        'show_timer',
        'starts_at',
        'ends_at',
        'seo_title',
        'seo_description',
        'description',
        'image_id',
        'banner_id',
    ];

    protected $casts = [
        'show_timer' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function banner(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'banner_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'offer_product')
            ->withPivot('sort')
            ->orderBy('offer_product.sort');
    }

    /** Active and inside its date range (for the storefront later). */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now());
    }

    /** Save the product list in the order shown in the form. */
    public function syncProducts(array $ids): void
    {
        $sync = [];

        foreach (array_values(array_unique(array_map('intval', $ids))) as $i => $id) {
            $sync[$id] = ['sort' => $i];
        }

        $this->products()->sync($sync);
    }
}
