@php
    $setting = \App\Models\SiteSetting::current();
    $base = config('sadik.company');
    $company = [
        'name' => $setting->site_name ?: $base['name'],
        'address' => $setting->address ?: $base['address'],
        'email' => $setting->email ?: $base['email'],
        'phone' => $setting->firstPhone() ?: $base['phone'],
    ];
    $fmt = fn($n) => '৳' . number_format((float) $n);

    $addressLines = function (array $a) {
        $area = \App\Models\Area::find($a['area_id'] ?? null)?->name;
        $city = \App\Models\City::find($a['city_id'] ?? null)?->name;
        $division = \App\Models\Division::find($a['division_id'] ?? null)?->name;

        return array_values(array_filter([
            $a['address_1'] ?? null,
            $a['address_2'] ?? null,
            $area,
            $city,
            $division,
        ]));
    };

    $billing = $order->billing ?? [];
    $shipping = $order->shipping ?? [];
    $paid = $order->paidTotal();
    $due = $order->dueTotal();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->code }}</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #0f766e;
            --secondary: #134e4a;
            --text: #1f2937;
            --border: #d6e3e0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Inter, sans-serif;
            color: var(--text);
            margin: 0;
            padding: 24px;
            font-size: 13px;
            background: #fff;
        }

        .wrap {
            max-width: 820px;
            margin: 0 auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 18px;
            border-bottom: 2px solid var(--secondary);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 20px;
            color: var(--secondary);
        }

        .brand img {
            width: 40px;
            height: 40px;
        }

        .meta {
            text-align: right;
            line-height: 1.7;
        }

        .meta strong.code {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 18px;
            color: var(--secondary);
        }

        .parties {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 22px 0;
            line-height: 1.55;
        }

        .parties h4 {
            margin: 0 0 6px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 12px;
            padding: 8px 6px;
            border-bottom: 1px solid var(--border);
            color: var(--secondary);
        }

        td {
            padding: 10px 6px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .num {
            text-align: right;
            white-space: nowrap;
        }

        .thumb {
            width: 48px;
            height: 48px;
            border: 1px solid var(--border);
            border-radius: 6px;
            object-fit: contain;
            background: #fff;
        }

        .thumb-empty {
            width: 48px;
            height: 48px;
            border: 1px solid var(--border);
            border-radius: 6px;
        }

        .small {
            font-size: 12px;
            color: #6b7280;
        }

        .totals {
            width: 340px;
            margin: 14px 0 0 auto;
        }

        .totals td {
            border: 0;
            padding: 5px 6px;
        }

        .totals td:first-child {
            white-space: nowrap;
        }

        .totals .ship-note td {
            white-space: normal;
            padding-top: 0;
            font-size: 12px;
            color: #6b7280;
            text-align: left;
        }

        .totals .grand td {
            border-top: 1px solid var(--border);
            font-weight: 700;
            font-size: 16px;
            padding-top: 10px;
        }

        .green {
            color: #16a34a;
            font-weight: 700;
        }

        .red {
            color: #dc2626;
            font-weight: 700;
        }

        .notes {
            margin-top: 26px;
        }

        .notes ul {
            margin: 6px 0 0;
            padding-left: 18px;
            line-height: 1.7;
            color: #4b5563;
        }

        .actions {
            text-align: center;
            margin-bottom: 18px;
        }

        .actions button {
            background: var(--primary);
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 9px 20px;
            font-size: 14px;
            cursor: pointer;
        }

        @media print {
            .actions {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="actions"><button onclick="window.print()">Print invoice</button></div>

        <div class="top">
            <div class="brand">
                <img src="{{ asset('images/logo-mark.svg') }}" alt="">
                <span>{{ $company['name'] }}</span>
            </div>
            <div class="meta">
                Invoice: <strong class="code">{{ $order->code }}</strong><br>
                Date: {{ $order->created_at->timezone('Asia/Dhaka')->format('d/m/Y h:i A') }}<br>
                @php $executive = $order->careBy ?? $order->assignedTo; @endphp
                @if ($executive) Care By: {{ $executive->name }} @endif
            </div>
        </div>

        <div class="parties">
            <div>
                <h4>From</h4>
                <strong>{{ $company['name'] }}</strong><br>
                @if (filled($company['address'])) {{ $company['address'] }}<br> @endif
                @if (filled($company['email'])) {{ $company['email'] }}<br> @endif
                @if (filled($company['phone'])) {{ $company['phone'] }} @endif
            </div>
            <div>
                <h4>Bill to</h4>
                <strong>{{ $billing['name'] ?? '' }}</strong><br>
                @foreach ($addressLines($billing) as $line) {{ $line }}<br> @endforeach
                Mobile: {{ $billing['phone'] ?? '' }}
            </div>
            <div>
                <h4>Ship to</h4>
                <strong>{{ $shipping['name'] ?? '' }}</strong><br>
                @foreach ($addressLines($shipping) as $line) {{ $line }}<br> @endforeach
                {{ $shipping['phone'] ?? '' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Image</th>
                    <th>Product</th>
                    <th class="num">Quantity</th>
                    <th class="num">Unit price</th>
                    <th class="num">Total price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    @php $image = $item->product?->mainImage(); @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($image && filled($image->url))
                                <img class="thumb" src="{{ url($image->url) }}" alt="">
                            @else
                                <div class="thumb-empty"></div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $item->product_name }}</strong>
                            @if ($item->variation_label) <span class="small">({{ $item->variation_label }})</span> @endif
                            @php
                                $warranty = filled($item->warranty_summary)
                                    ? $item->warranty_summary
                                    : trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(
                                        preg_replace('/<\/(p|li|div)>|<br\s*\/?>/i', ' ', (string) $item->product?->warranty_description)
                                    ))));
                            @endphp
                            @if ($warranty !== '')
                                <div class="small">Warranty: {{ $warranty }}</div>
                            @endif
                            @if ($item->installation_name)
                                <div class="small">{{ $item->installation_name }} × {{ $item->quantity }}
                                    ({{ $fmt($item->installation_charge) }} each)</div>
                            @endif
                        </td>
                        <td class="num">{{ $item->quantity }}</td>
                        <td class="num">{{ $fmt($item->unit_price) }}</td>
                        <td class="num">{{ $fmt($item->line_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td>Subtotal</td>
                <td class="num">{{ $fmt($order->subtotal) }}</td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td class="num">{{ $fmt($order->shipping_total) }}</td>
            </tr>
            @if ($order->delivery_type_name)
                <tr class="ship-note">
                    <td colspan="2">via {{ $order->delivery_type_name }}</td>
                </tr>
            @endif
            @if ((float) $order->installation_total > 0)
                <tr>
                    <td>Installation</td>
                    <td class="num">{{ $fmt($order->installation_total) }}</td>
                </tr>
            @endif
            @if ((float) $order->extra_charge > 0)
                <tr>
                    <td>Extra charge</td>
                    <td class="num">{{ $fmt($order->extra_charge) }}</td>
                </tr>
            @endif
            <tr>
                <td>Discount</td>
                <td class="num">{{ $fmt($order->discount) }}</td>
            </tr>
            <tr>
                <td class="green">Total Paid</td>
                <td class="num green">{{ $fmt($paid) }}</td>
            </tr>
            <tr>
                <td class="red">Total Due</td>
                <td class="num red">{{ $fmt($due) }}</td>
            </tr>
            <tr class="grand">
                <td>Total</td>
                <td class="num">{{ $fmt($order->total) }}</td>
            </tr>
        </table>

        <div class="notes">
            <strong>Note:</strong>
            <ul>
                <li>Make the payment first then receive the product.</li>
                <li>Check the physical condition in front of the rider. After proper verification, provide the OTP or
                    Receiving Sign; otherwise, we will not accept any complaint regarding physical damage or missing
                    items.</li>
                <li>Keep the product box and warranty card to claim the warranty.</li>
                <li>Installation of the TV, AC, and Washing machine may be delayed due to unavoidable reasons.</li>
                <li>The product warranty and service will be provided by the brand.</li>
            </ul>
        </div>
    </div>
</body>

</html>