<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrackOrderController extends Controller
{
    private const TZ = 'Asia/Dhaka';

    /** Public timeline, in order. Internal sub-statuses are never shown. */
    private const STEPS = [
        ['Order placed', 'We received your order.'],
        ['Order confirmed', 'Your order is confirmed.'],
        ['Prepared for delivery', 'Your products are packed and ready.'],
        ['On the way', 'Your order is with our delivery team.'],
        ['Delivered', 'Your order has been delivered.'],
    ];

    public function index()
    {
        return view('track-order.index', ['order' => null]);
    }

    public function search(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $phone = $this->normalizePhone($data['phone']);

        $order = Order::with(['items', 'histories'])
            ->where('code', strtoupper(trim($data['code'])))
            ->first();

        $matches = $order && $phone !== '' && (
            $this->normalizePhone($order->billing['phone'] ?? '') === $phone
            || $this->normalizePhone($order->shipping['phone'] ?? '') === $phone
        );

        // Same message for "no such order" and "wrong phone", so codes cannot be probed.
        if (! $matches) {
            return back()
                ->withInput($request->only('code', 'phone'))
                ->withErrors(['code' => 'We could not find an order with that code and phone number. Please check both and try again.']);
        }

        return view('track-order.index', ['order' => $this->present($order)]);
    }

    /** Only safe, customer-facing facts. No payment notes, staff names or internal sub-statuses. */
    private function present(Order $order): array
    {
        $status = $order->status;
        $cancelled = $status === OrderStatus::Cancelled;
        $current = $this->stepOf($status);

        $byLabel = collect(OrderStatus::cases())->mapWithKeys(fn (OrderStatus $s) => [$s->getLabel() => $s]);

        $times = [0 => $order->created_at];
        $cancelledAt = null;

        foreach ($order->histories->sortBy('id') as $h) {
            if (! str_starts_with((string) $h->action, 'Status updated to ')) {
                continue;
            }

            $s = $byLabel[Str::after($h->action, 'Status updated to ')] ?? null;

            if (! $s) {
                continue;
            }

            if ($s === OrderStatus::Cancelled) {
                $cancelledAt = $h->created_at;
                continue;
            }

            $times[$this->stepOf($s)] = $h->created_at;
        }

        $steps = [];

        foreach (self::STEPS as $i => [$title, $text]) {
            $reached = ! $cancelled && $i <= $current;

            $steps[] = [
                'title' => $title,
                'text' => $text,
                'done' => $reached,
                'current' => $reached && $i === $current,
                'at' => ($reached && isset($times[$i])) ? $times[$i]->copy()->setTimezone(self::TZ)->format('d M Y, h:i A') : null,
            ];
        }

        $paid = $order->paidTotal();

        return [
            'code' => $order->code,
            'placed' => $order->created_at->copy()->setTimezone(self::TZ)->format('d M Y, h:i A'),
            'statusLabel' => $status->getLabel(),
            'cancelled' => $cancelled,
            'cancelledAt' => $cancelledAt?->copy()->setTimezone(self::TZ)->format('d M Y, h:i A'),
            'notice' => $status === OrderStatus::ProductShortage
                ? 'Some items are being restocked. Our team will contact you shortly.'
                : null,
            'steps' => $steps,
            'items' => $order->items->map(fn ($i) => ['name' => $i->product_name, 'qty' => (int) $i->quantity])->all(),
            'total' => (float) $order->total,
            'paid' => $paid,
            'due' => $order->dueTotal(),
            'deliveryType' => $order->delivery_type_name,
        ];
    }

    private function stepOf(OrderStatus $status): int
    {
        return match ($status) {
            OrderStatus::PendingPayment, OrderStatus::Processing => 0,
            OrderStatus::Confirmed, OrderStatus::ProductShortage => 1,
            OrderStatus::PreparedForDelivery => 2,
            OrderStatus::InDelivery, OrderStatus::InDeliveryPathao => 3,
            OrderStatus::Delivered => 4,
            OrderStatus::Cancelled => -1,
        };
    }

    /** 01XXXXXXXXX, whether typed as +8801..., 8801..., or with spaces and dashes. */
    private function normalizePhone(?string $phone): string
    {
        $d = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($d, '880')) {
            return '0' . substr($d, 3);
        }

        if (strlen($d) === 10 && str_starts_with($d, '1')) {
            return '0' . $d;
        }

        return $d;
    }
}
