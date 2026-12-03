<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:8px;">
    <tr>
        <td style="padding:24px;">
            <h2 style="margin:0 0 4px;font-size:20px;">{{ config('app.name') }}</h2>
            <p style="margin:0 0 20px;color:#6b7280;">Daily summary &middot; {{ $summary['label'] }}</p>

            <p style="margin:0;font-size:13px;color:#6b7280;">SALES (excluding cancelled)</p>
            <p style="margin:2px 0;font-size:30px;font-weight:bold;">৳{{ number_format($summary['sales_total']) }}</p>
            <p style="margin:0 0 20px;color:#6b7280;">
                {{ $summary['sales_count'] }} orders
                @if ($summary['change'] !== null)
                    &middot; {{ $summary['change'] >= 0 ? '+' : '' }}{{ $summary['change'] }}% vs the day before
                @endif
            </p>

            <p style="margin:0 0 20px;padding:12px;background:#f9fafb;border-radius:6px;">
                <strong>Month so far:</strong> ৳{{ number_format($summary['month_total']) }}
                from {{ $summary['month_count'] }} orders
            </p>

            <h3 style="margin:0 0 8px;font-size:15px;">Orders placed: {{ $summary['placed'] }}</h3>
            @if ($summary['statuses']->isEmpty())
                <p style="color:#6b7280;">No orders on this day.</p>
            @else
                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;margin-bottom:20px;font-size:14px;">
                    @foreach ($summary['statuses'] as $row)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td>{{ \Illuminate\Support\Str::headline($row->status) }}</td>
                            <td align="right">{{ $row->orders }}</td>
                            <td align="right">৳{{ number_format($row->total) }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif

            <h3 style="margin:0 0 8px;font-size:15px;">Low stock ({{ $summary['low_at'] }} or fewer): {{ $summary['low_count'] }}</h3>
            @if ($summary['low_stock']->isEmpty())
                <p style="color:#6b7280;">Nothing is running low.</p>
            @else
                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                    @foreach ($summary['low_stock'] as $product)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td align="right"><strong>{{ $product->stock_count }}</strong> left</td>
                        </tr>
                    @endforeach
                </table>
                @if ($summary['low_count'] > $summary['low_stock']->count())
                    <p style="color:#6b7280;font-size:13px;">Showing the {{ $summary['low_stock']->count() }} lowest. Check the admin panel for the rest.</p>
                @endif
            @endif
        </td>
    </tr>
</table>
</body>
</html>
