<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsActivity;

class RewardSetting extends Model
{
    use LogsActivity;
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
