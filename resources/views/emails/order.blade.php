@php
    $name = ($order->shipping['name'] ?? null) ?: $order->customer?->name;
    $phone = ($order->shipping['phone'] ?? null) ?: $order->customer?->phone;
    $address = collect([
        rtrim(trim((string) ($order->shipping['address_1'] ?? '')), " .,"),
        $order->shippingArea?->name,
        $order->shippingCity?->name,
    ])->filter()->implode(', ');
    $payment = $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Card on Delivery';
    $money = fn($n) => '৳' . number_format((float) $n);
@endphp
<!doctype html>
<html>

<body style="margin:0;padding:24px;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:8px;">
        <tr>
            <td style="padding:24px 28px;background:#0F766E;color:#ffffff;border-radius:8px 8px 0 0;">
                <div style="font-size:20px;font-weight:bold;">{{ config('app.name') }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 28px;">
                <h2 style="margin:0 0 8px;font-size:20px;">
                    {{ $forAdmin ? 'New order received' : 'Thank you for your order!' }}
                </h2>
                <p style="margin:0 0 20px;color:#6b7280;">Order <strong>{{ $order->code }}</strong></p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="font-size:14px;line-height:1.6;margin-bottom:20px;">
                    <tr>
                        <td style="color:#6b7280;width:110px;vertical-align:top;">Customer</td>
                        <td>{{ $name }}@if ($phone) · {{ $phone }}@endif</td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;vertical-align:top;">Address</td>
                        <td>{{ $address }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;vertical-align:top;">Delivery</td>
                        <td>{{ $order->delivery_type_name }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;vertical-align:top;">Payment</td>
                        <td>{{ $payment }}</td>
                    </tr>
                    @if ($order->delivery_instruction)
                        <tr>
                            <td style="color:#6b7280;vertical-align:top;">Note</td>
                            <td>{{ $order->delivery_instruction }}</td>
                        </tr>
                    @endif
                </table>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="font-size:14px;border-top:1px solid #e5e7eb;">
                    @foreach ($order->items as $item)
                        <tr>
                            <td style="padding:10px 0;border-bottom:1px solid #e5e7eb;">
                                {{ $item->product_name }}@if ($item->variation_label) ({{ $item->variation_label }})@endif
                                @if ($item->installation_name)<br><span style="color:#6b7280;font-size:12px;">+
                                {{ $item->installation_name }}</span>@endif
                            </td>
                            <td style="padding:10px 8px;border-bottom:1px solid #e5e7eb;text-align:center;">×
                                {{ $item->quantity }}
                            </td>
                            <td style="padding:10px 0;border-bottom:1px solid #e5e7eb;text-align:right;">
                                {{ $money($item->unit_price * $item->quantity) }}
                            </td>
                        </tr>
                    @endforeach
                </table>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="font-size:14px;margin-top:12px;">
                    <tr>
                        <td style="color:#6b7280;">Subtotal</td>
                        <td style="text-align:right;">{{ $money($order->subtotal) }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;">Delivery</td>
                        <td style="text-align:right;">{{ $money($order->shipping_total) }}</td>
                    </tr>
                    @if ($order->installation_total > 0)
                        <tr>
                            <td style="color:#6b7280;">Installation</td>
                            <td style="text-align:right;">{{ $money($order->installation_total) }}</td>
                        </tr>
                    @endif
                    @if ($order->discount > 0)
                        <tr>
                            <td style="color:#6b7280;">Discount</td>
                            <td style="text-align:right;">-{{ $money($order->discount) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding-top:8px;font-weight:bold;font-size:16px;">Total</td>
                        <td style="padding-top:8px;text-align:right;font-weight:bold;font-size:16px;">
                            {{ $money($order->total) }}
                        </td>
                    </tr>
                </table>

                @unless ($forAdmin)
                    <p style="margin:24px 0 0;font-size:14px;color:#374151;">We will call you soon to confirm your order.
                        You can follow it any time from your account.</p>
                    <p style="margin:24px 0 8px;text-align:center;">
                        <a href="{{ URL::signedRoute('invoice.public', ['code' => $order->code]) }}"
                            style="display:inline-block;background:#0F766E;color:#ffffff;padding:12px 24px;border-radius:6px;text-decoration:none;font-weight:bold;font-size:14px;">View
                            / Download Invoice</a>
                    </p>
                    <p style="margin:0;text-align:center;font-size:12px;color:#6b7280;">On the invoice page, click “Print
                        invoice” and choose “Save as PDF”.</p>
                @endunless
            </td>
        </tr>
        <tr>
            <td style="padding:16px 28px;font-size:12px;color:#9ca3af;text-align:center;">
                {{ config('sadik.company.name') }} · {{ config('sadik.company.phone') }}
            </td>
        </tr>
    </table>
</body>

</html>