<?php

namespace App\Support;

use App\Models\Order;

class CustomerOrderStatus
{
    public static function value(Order $order): string
    {
        return $order->status instanceof \BackedEnum ? $order->status->value : (string) $order->status;
    }

    public static function label(Order $order): string
    {
        return match (self::value($order)) {
            'pending_payment' => 'Pending Payment',
            'processing', 'product_shortage' => 'Processing',
            'confirmed' => 'Confirmed',
            'prepared_for_delivery' => 'Preparing for Delivery',
            'in_delivery', 'in_delivery_pathao' => 'In Delivery',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => ucfirst(str_replace('_', ' ', self::value($order))),
        };
    }

    /** CSS tone: red | green | amber | teal */
    public static function tone(Order $order): string
    {
        return match (self::value($order)) {
            'cancelled' => 'red',
            'delivered' => 'green',
            'pending_payment' => 'amber',
            default => 'teal',
        };
    }

    /** How many History steps are reached (0 = none, 5 = delivered). */
    public static function step(Order $order): int
    {
        return match (self::value($order)) {
            'pending_payment' => 1,
            'processing', 'confirmed', 'product_shortage' => 2,
            'prepared_for_delivery' => 3,
            'in_delivery', 'in_delivery_pathao' => 4,
            'delivered' => 5,
            default => 0,
        };
    }

    public static function isOngoing(Order $order): bool
    {
        return ! in_array(self::value($order), ['delivered', 'cancelled'], true);
    }
}
