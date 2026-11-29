<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AbandonedCart extends Customer
{
    protected $table = 'customers';

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'customer_id');
    }

    public function cartFollowUp(): HasOne
    {
        return $this->hasOne(CartFollowUp::class, 'customer_id');
    }
}
