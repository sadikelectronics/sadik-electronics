<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerPointTransaction;
use App\Models\Order;
use App\Models\RewardSetting;
use Illuminate\Support\Facades\DB;

class RewardPoints
{
    /** Order statuses from which points are earned. Edit this list to change the rule. */
    public const EARNING_STATUSES = [
        'delivered',
    ];

    /**
     * Order statuses that give spent points back to the customer.
     * Must match the values in app/Enums/OrderStatus.php. Edit this list if your cancel status is named differently.
     */
    public const REFUND_STATUSES = [
        'cancelled',
        'canceled',
    ];

    /** Points this order is worth (1 point per "purchase taka" in Reward Setting). */
    public static function pointsFor(Order $order): int
    {
        $perPoint = (float) RewardSetting::current()->purchase_per_point;

        if ($perPoint <= 0) {
            return 0;
        }

        $amount = max(0, (float) $order->subtotal - (float) $order->discount);

        return (int) floor($amount / $perPoint);
    }

    public static function sync(Order $order): void
    {
        if (!$order->customer_id) {
            return;
        }

        $status = $order->status instanceof \BackedEnum ? $order->status->value : (string) $order->status;

        // Give spent points back when the order is cancelled (and take them back if it is reopened).
        self::syncRefund($order, $status);

        $target = in_array($status, self::EARNING_STATUSES, true)
            ? self::pointsFor($order)
            : 0;

        // Only earned / reversed entries count here, so points spent on the order do not mix in.
        $current = (int) CustomerPointTransaction::where('order_id', $order->id)
            ->whereIn('type', ['earned', 'reversed'])
            ->sum('points');
        $delta = $target - $current;

        if ($delta === 0) {
            return;
        }

        DB::transaction(function () use ($order, $delta, $target) {
            CustomerPointTransaction::create([
                'customer_id' => $order->customer_id,
                'order_id' => $order->id,
                'points' => $delta,
                'type' => $delta > 0 ? 'earned' : 'reversed',
                'note' => ($delta > 0 ? 'Earned' : 'Reversed') . ' on order ' . $order->code
                    . ' (order now worth ' . $target . ' pts)',
            ]);

            self::refreshBalance($order->customer_id);
        });
    }

    /** Points the customer spends at checkout on this order (stored as a negative "spent" entry). */
    public static function spend(Customer $customer, Order $order, int $points): void
    {
        if ($points <= 0) {
            return;
        }

        DB::transaction(function () use ($customer, $order, $points) {
            $balance = (int) Customer::whereKey($customer->id)->lockForUpdate()->value('points');

            if ($points > $balance) {
                throw new \RuntimeException('Not enough reward points.');
            }

            CustomerPointTransaction::create([
                'customer_id' => $customer->id,
                'order_id' => $order->id,
                'points' => -$points,
                'type' => 'spent',
                'note' => 'Spent at checkout on order ' . $order->code,
            ]);

            self::refreshBalance($customer->id);
        });
    }

    /** Manual add (positive) or deduct (negative) by an admin. */
    public static function adjust(Customer $customer, int $points, ?string $note = null, ?int $userId = null): void
    {
        if ($points === 0) {
            return;
        }

        DB::transaction(function () use ($customer, $points, $note, $userId) {
            CustomerPointTransaction::create([
                'customer_id' => $customer->id,
                'order_id' => null,
                'points' => $points,
                'type' => 'adjusted',
                'note' => $note ?: 'Manual adjustment',
                'created_by' => $userId,
            ]);

            self::refreshBalance($customer->id);
        });
    }

    /** Refunds of spent points are stored as "adjusted" entries linked to the order. */
    private static function syncRefund(Order $order, string $status): void
    {
        $spent = abs((int) CustomerPointTransaction::where('order_id', $order->id)
            ->where('type', 'spent')
            ->sum('points'));

        if ($spent === 0) {
            return;
        }

        $refunded = (int) CustomerPointTransaction::where('order_id', $order->id)
            ->where('type', 'adjusted')
            ->sum('points');

        $target = in_array($status, self::REFUND_STATUSES, true) ? $spent : 0;
        $delta = $target - $refunded;

        if ($delta === 0) {
            return;
        }

        DB::transaction(function () use ($order, $delta) {
            CustomerPointTransaction::create([
                'customer_id' => $order->customer_id,
                'order_id' => $order->id,
                'points' => $delta,
                'type' => 'adjusted',
                'note' => ($delta > 0 ? 'Points refunded' : 'Refund withdrawn') . ' — order ' . $order->code,
            ]);

            self::refreshBalance($order->customer_id);
        });
    }

    private static function refreshBalance(int $customerId): void
    {
        Customer::whereKey($customerId)->update([
            'points' => max(0, (int) CustomerPointTransaction::where('customer_id', $customerId)->sum('points')),
        ]);
    }
}