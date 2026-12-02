<?php

namespace App\Services;

use App\Models\Coupon;

class CouponService
{
    public const SESSION_KEY = 'cart.coupon';

    public function find(string $code): ?Coupon
    {
        return Coupon::where('code', strtoupper(trim($code)))->first();
    }

    /** Returns an error message, or null when the coupon can be used right now. */
    public function check(Coupon $coupon, array $lines): ?string
    {
        if (now()->lt($coupon->starts_at)) {
            return 'This coupon is not active yet.';
        }

        if (now()->gt($coupon->ends_at)) {
            return 'This coupon has expired.';
        }

        if (! DiscountRules::lineDiscounts($coupon, $lines)) {
            return 'This coupon does not apply to the products in your cart.';
        }

        return null;
    }

    public function discount(Coupon $coupon, array $lines): float
    {
        return round(array_sum(DiscountRules::lineDiscounts($coupon, $lines)), 2);
    }

    /** The valid coupon stored in this session, or null (and cleared if it stopped being valid). */
    public function current(array $lines): ?Coupon
    {
        $code = session(self::SESSION_KEY);

        if (! $code || ! $lines) {
            return null;
        }

        $coupon = $this->find($code);

        if (! $coupon || $this->check($coupon, $lines)) {
            session()->forget(self::SESSION_KEY);

            return null;
        }

        return $coupon;
    }

    public function applied(array $lines): ?array
    {
        $coupon = $this->current($lines);

        if (! $coupon) {
            return null;
        }

        return [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'amount' => $this->discount($coupon, $lines),
        ];
    }
}
