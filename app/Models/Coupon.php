<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use LogsActivity;

    protected $fillable = [
        'code',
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

    public function isRunning(): bool
    {
        return now()->between($this->starts_at, $this->ends_at);
    }
}
