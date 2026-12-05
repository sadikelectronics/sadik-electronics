<?php

namespace App\Services;

use App\Mail\ClaimCustomerMail;
use App\Mail\ClaimStaffMail;
use App\Models\OrderClaim;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ClaimMailer
{
    /** Alert the shop owner about a new request. */
    public static function staff(OrderClaim $claim): void
    {
        $to = config('sadik.order_alert_email');

        if (blank($to)) {
            return;
        }

        try {
            Mail::to($to)->send(new ClaimStaffMail($claim->loadMissing(['order', 'customer', 'item'])));
        } catch (Throwable $e) {
            Log::warning('Claim staff mail failed: '.$e->getMessage());
        }
    }

    /** Tell the customer their request was approved or rejected. */
    public static function customer(OrderClaim $claim): void
    {
        $claim->loadMissing(['order', 'customer', 'item']);

        $to = $claim->customer?->email;

        if (blank($to)) {
            return;
        }

        try {
            Mail::to($to)->send(new ClaimCustomerMail($claim));
        } catch (Throwable $e) {
            Log::warning('Claim customer mail failed: '.$e->getMessage());
        }
    }
}
