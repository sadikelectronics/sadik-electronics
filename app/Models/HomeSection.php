<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = [
        'type',
        'name',
        'url',
        'description',
        'is_active',
        'priority',
        'images',
        'product_ids',
        'category_ids',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'images' => 'array',
        'product_ids' => 'array',
        'category_ids' => 'array',
    ];
}
