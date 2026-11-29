<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    public const LABELS = [
        'home' => 'Home',
        'office' => 'Office',
        'partner' => 'Partner',
        'others' => 'Others',
    ];

    protected $fillable = [
        'customer_id',
        'label',
        'name',
        'phone',
        'address',
        'division_id',
        'city_id',
        'area_id',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}
