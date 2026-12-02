<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    use FlushesSiteCache, LogsActivity;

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
