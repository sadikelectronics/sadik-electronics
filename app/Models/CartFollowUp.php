<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartFollowUp extends Model
{
    protected $fillable = ['customer_id', 'called', 'called_at', 'called_by', 'note'];

    protected function casts(): array
    {
        return [
            'called' => 'boolean',
            'called_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'called_by');
    }
}
