<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Wishlist extends Model
{
    protected $fillable = ['customer_id', 'product_id'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Product ids in the logged-in customer's wishlist (empty for guests). */
    public static function idsFor(): array
    {
        static $cache = [];

        $id = Auth::guard('customer')->id();

        if (! $id) {
            return [];
        }

        return $cache[$id] ??= static::where('customer_id', $id)
            ->pluck('product_id')
            ->map(fn ($i) => (int) $i)
            ->all();
    }
}
