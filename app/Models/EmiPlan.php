<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmiPlan extends Model
{
    use LogsActivity;

    protected $fillable = ['bank_id', 'months', 'interest_percent'];

    protected function casts(): array
    {
        return [
            'months' => 'integer',
            'interest_percent' => 'decimal:2',
        ];
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(EmiBank::class, 'bank_id');
    }

    /** Total the customer pays back over the whole plan. */
    public function totalFor(float $price): float
    {
        return round($price * (1 + (float) $this->interest_percent / 100), 2);
    }

    /** Monthly installment, rounded up to a whole taka. */
    public function monthlyFor(float $price): int
    {
        return (int) ceil($this->totalFor($price) / max(1, $this->months));
    }
}
