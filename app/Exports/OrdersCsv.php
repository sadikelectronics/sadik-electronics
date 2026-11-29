<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrdersCsv
{
    private const TZ = 'Asia/Dhaka';

    public static function download(array $data): StreamedResponse
    {
        $from = Carbon::parse($data['from'], self::TZ)->startOfDay();
        $to = Carbon::parse($data['to'], self::TZ)->endOfDay();
        $tz = config('app.timezone');

        $query = Order::query()
            ->with(['items', 'assignedTo', 'careBy', 'shippingCity', 'shippingArea'])
            ->withSum('payments', 'amount')
            ->whereBetween('created_at', [$from->copy()->setTimezone($tz), $to->copy()->setTimezone($tz)])
            ->when(filled($data['status'] ?? null), fn ($q) => $q->where('status', $data['status']))
            ->when(filled($data['executive'] ?? null), fn ($q) => $q->where('assigned_to', $data['executive']));

        $name = 'orders-' . $from->format('Y-m-d') . '-to-' . $to->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads Bangla correctly

            self::put($out, [
                'Order code', 'Date', 'Status', 'Customer', 'Phone', 'Address', 'City', 'Area', 'Delivery type',
                'Items', 'Quantity', 'Subtotal', 'Delivery', 'Installation', 'Extra charge', 'Discount',
                'Coupon', 'Coupon discount', 'Checkout discount', 'Total', 'Paid', 'Due', 'Payment method',
                'Sales executive', 'Care by', 'Source',
            ]);

            foreach ($query->lazyById(500) as $o) {
                $bill = $o->billing ?? [];

                self::put($out, [
                    $o->code,
                    $o->created_at->copy()->setTimezone(self::TZ)->format('d/m/Y h:i A'),
                    $o->status?->getLabel(),
                    $bill['name'] ?? '',
                    $bill['phone'] ?? '',
                    $bill['address_1'] ?? '',
                    $o->shippingCity?->name,
                    $o->shippingArea?->name,
                    $o->delivery_type_name,
                    $o->items->map(fn ($i) => $i->product_name . ' x' . $i->quantity)->implode('; '),
                    (int) $o->items->sum('quantity'),
                    (float) $o->subtotal,
                    (float) $o->shipping_total,
                    (float) $o->installation_total,
                    (float) $o->extra_charge,
                    (float) $o->discount,
                    $o->coupon_code,
                    (float) $o->coupon_discount,
                    (float) $o->checkout_discount,
                    (float) $o->total,
                    $o->paidTotal(),
                    $o->dueTotal(),
                    $o->payment_method,
                    $o->assignedTo?->name,
                    $o->careBy?->name,
                    $o->source?->value,
                ]);
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** One CSV line. Text that looks like a spreadsheet formula gets a leading apostrophe. */
    private static function put($out, array $row): void
    {
        $row = array_map(
            fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v,
            $row
        );

        fputcsv($out, $row, ',', '"', '');
    }
}
