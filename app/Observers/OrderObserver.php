<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\RewardPoints;

class OrderObserver
{
    public function saved(Order $order): void
    {
        if ($order->wasRecentlyCreated || $order->wasChanged(['status', 'subtotal', 'discount', 'customer_id'])) {
            RewardPoints::sync($order);
        }
    }
}
