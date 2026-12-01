@php
    $site = \App\Models\SiteSetting::current();
    $shop = $site->site_name ?: 'Sadik Electronics';
    $phone = $site->firstPhone();
    $first = \Illuminate\Support\Str::words((string) ($order->customer?->name ?? ''), 1, '');
    $cancelled = $status === \App\Enums\OrderStatus::Cancelled;
    $delivered = $status === \App\Enums\OrderStatus::Delivered;
@endphp
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>

<body style="margin:0;padding:0;background:#F7FAF9;font-family:Arial,Helvetica,sans-serif;color:#1F2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background:#F7FAF9;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:560px;background:#ffffff;border:1px solid #D6E3E0;border-radius:6px;">
                    <tr>
                        <td
                            style="background:#0F766E;color:#ffffff;padding:18px 24px;font-size:18px;font-weight:bold;border-radius:6px 6px 0 0;">
                            {{ $shop }}</td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <h2 style="margin:0 0 12px;font-size:20px;color:{{ $cancelled ? '#B91C1C' : '#134E4A' }};">
                                {{ $copy['title'] }}</h2>
                            <p style="margin:0 0 12px;font-size:15px;line-height:1.5;">
                                Hello{{ $first ? ' ' . $first : '' }},</p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.5;">{{ $copy['text'] }}</p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#F7FAF9;border:1px solid #D6E3E0;border-radius:6px;margin:0 0 18px;">
                                <tr>
                                    <td style="padding:12px 14px;font-size:14px;color:#6B7280;">Order</td>
                                    <td style="padding:12px 14px;font-size:14px;font-weight:bold;text-align:right;">
                                        {{ $order->code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 14px 12px;font-size:14px;color:#6B7280;">Items</td>
                                    <td style="padding:0 14px 12px;font-size:14px;text-align:right;">
                                        {{ $order->items->sum('quantity') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 14px 12px;font-size:14px;color:#6B7280;">Total</td>
                                    <td style="padding:0 14px 12px;font-size:14px;font-weight:bold;text-align:right;">৳
                                        {{ number_format((float) $order->total) }}</td>
                                </tr>
                            </table>

                            @unless ($cancelled)
                                <p style="margin:0 0 10px;">
                                    <a href="{{ url('/track-order') }}"
                                        style="display:inline-block;background:#0F766E;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:6px;font-size:14px;font-weight:bold;">Track
                                        your order</a>
                                </p>
                                <p style="margin:0 0 18px;">
                                    <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('invoice.public', ['code' => $order->code]) }}"
                                        style="color:#0F766E;font-size:14px;">View / download invoice</a>
                                    @if ($delivered)
                                        &nbsp;·&nbsp; <a href="{{ url('/account/orders') }}"
                                            style="color:#0F766E;font-size:14px;">Write a review</a>
                                    @endif
                                </p>
                            @endunless

                            <p style="margin:0;font-size:13px;line-height:1.5;color:#6B7280;">
                                Questions? Contact
                                us{{ $phone ? ' on ' . $phone : '' }}{{ $site->email ? ' or ' . $site->email : '' }}.
                            </p>
                        </td>
                    </tr>
                </table>
                <p style="margin:14px 0 0;font-size:12px;color:#9CA3AF;">© {{ date('Y') }} {{ $shop }}</p>
            </td>
        </tr>
    </table>
</body>

</html>