<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecificationTemplate extends Model
{
    protected $fillable = [
        'name',
        'groups',
    ];

    protected function casts(): array
    {
        return [
            'groups' => 'array',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
