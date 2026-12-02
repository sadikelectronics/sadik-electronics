<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CheckoutDiscount extends Model
{
    use LogsActivity;

    protected $fillable = [
        'title',
        'type',
        'amount',
        'starts_at',
        'ends_at',
        'product_ids',
        'category_ids',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'product_ids' => 'array',
        'category_ids' => 'array',
    ];
}
