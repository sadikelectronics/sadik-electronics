<?php

namespace App\Observers;

use App\Mail\OrderStatusMail;
use App\Models\Order;
use App\Services\RewardPoints;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    public function saved(Order $order): void
    {
        if ($order->wasRecentlyCreated || $order->wasChanged(['status', 'subtotal', 'discount', 'customer_id'])) {
            RewardPoints::sync($order);
        }
    }

    /** Tell the customer when the order reaches a step they care about. */
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $status = $order->status;

        if (! in_array($status, OrderStatusMail::notifies(), true)) {
            return;
        }

        try {
            $order->loadMissing('customer');
            $email = $order->customer?->email;

            if ($email) {
                Mail::to($email)->queue(new OrderStatusMail($order, $status));
            }
        } catch (\Throwable $e) {
            report($e); // an email problem must never block a status change
        }
    }
}
