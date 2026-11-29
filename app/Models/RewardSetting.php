<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardSetting extends Model
{
    protected $fillable = ['taka_per_point', 'purchase_per_point', 'min_redeem_points'];

    protected function casts(): array
    {
        return [
            'taka_per_point' => 'float',
            'purchase_per_point' => 'float',
            'min_redeem_points' => 'float',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::create([]);
    }
}
