<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmiBank extends Model
{
    use LogsActivity;

    protected $fillable = ['name', 'logo_id', 'min_price', 'is_active', 'sort'];

    protected function casts(): array
    {
        return [
            'min_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function plans(): HasMany
    {
        return $this->hasMany(EmiPlan::class, 'bank_id')->orderBy('months');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    /** Active banks, A to Z. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('name');
    }
}
