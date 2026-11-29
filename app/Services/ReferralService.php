<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Referral;
use App\Models\RewardSetting;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    /** The customer's own code (created on first use for existing customers). */
    public static function codeFor(Customer $customer): string
    {
        if ($customer->referral_code) {
            return $customer->referral_code;
        }

        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (Customer::where('referral_code', $code)->exists());

        $customer->forceFill(['referral_code' => $code])->save();

        return $code;
    }

    public static function exists(string $code): bool
    {
        return Customer::where('referral_code', strtoupper(trim($code)))->exists();
    }

    /** Points the referrer gets for each friend who registers. */
    public static function rewardPoints(): int
    {
        $fromSetting = RewardSetting::current()->referral_points ?? null;

        return (int) ($fromSetting ?? config('sadik.referral_points', 50));
    }

    /** Link the new customer to the referrer and pay the reward. Silent if the code is unknown. */
    public static function attach(Customer $new, ?string $code): void
    {
        $code = strtoupper(trim((string) $code));

        if ($code === '') {
            return;
        }

        $referrer = Customer::where('referral_code', $code)->first();

        if (!$referrer || $referrer->id === $new->id) {
            return;
        }

        $points = self::rewardPoints();

        DB::transaction(function () use ($new, $referrer, $points) {
            $new->forceFill(['referred_by' => $referrer->id])->save();

            Referral::create([
                'referrer_id' => $referrer->id,
                'referred_id' => $new->id,
                'points' => $points,
            ]);

            if ($points > 0) {
                RewardPoints::adjust($referrer, $points, 'Referral reward — ' . $new->name . ' joined with your code');
            }
        });
    }
}
