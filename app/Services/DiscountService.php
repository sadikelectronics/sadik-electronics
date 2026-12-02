<?php

namespace App\Services;

use App\Models\CheckoutDiscount;

class DiscountService
{
    /**
     * Per product line the bigger of (coupon, checkout discount) is used, never both.
     * Ties go to the coupon.
     */
    public function calculate(array $lines, bool $withOffers = true): array
    {
        $empty = ['coupon_code' => null, 'coupon_discount' => 0.0, 'offer_discount' => 0.0, 'discount' => 0.0];

        if (! $lines) {
            return $empty;
        }

        $coupon = app(CouponService::class)->current($lines);
        $couponLines = $coupon ? DiscountRules::lineDiscounts($coupon, $lines) : [];

        $offerLines = [];

        $offers = $withOffers
            ? CheckoutDiscount::where('starts_at', '<=', now())->where('ends_at', '>=', now())->get()
            : collect();

        foreach ($offers as $offer) {
            foreach (DiscountRules::lineDiscounts($offer, $lines, false) as $key => $amount) {
                $offerLines[$key] = max($offerLines[$key] ?? 0, $amount);
            }
        }

        $couponTotal = 0.0;
        $offerTotal = 0.0;

        foreach ($lines as $line) {
            $k = $line['key'];
            $c = (float) ($couponLines[$k] ?? 0);
            $o = (float) ($offerLines[$k] ?? 0);

            if ($c <= 0 && $o <= 0) {
                continue;
            }

            if ($c >= $o) {
                $couponTotal += $c;
            } else {
                $offerTotal += $o;
            }
        }

        return [
            'coupon_code' => $couponTotal > 0 ? $coupon->code : null,
            'coupon_discount' => round($couponTotal, 2),
            'offer_discount' => round($offerTotal, 2),
            'discount' => round($couponTotal + $offerTotal, 2),
        ];
    }
}
