<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Concerns\LogsActivity;

class Customer extends Authenticatable
{
    use Notifiable, LogsActivity;

    protected $fillable = ['name', 'phone', 'email', 'birthday', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'birthday' => 'date',
            'points' => 'integer',
        ];
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function cartFollowUp(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CartFollowUp::class);
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(CustomerPointTransaction::class)->latest();
    }
}
