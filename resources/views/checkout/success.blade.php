@extends('layouts.store')

@section('title', 'Thank you — ' . \App\Models\SiteSetting::current()->site_name)

@push('styles')
    <style>
        .ty-wrap {
            max-width: 1440px;
            margin: 22px auto 40px;
            background: #fff;
            border-radius: 14px;
            padding: 40px 20px 56px;
            text-align: center;
        }

        .ty-art {
            width: 300px;
            max-width: 80%;
            margin: 0 auto 6px;
            display: block;
        }

        .ty-wrap h1 {
            margin: 0 0 12px;
            font: 800 36px 'Plus Jakarta Sans', sans-serif;
            color: #111;
        }

        .ty-wrap p {
            margin: 0 0 6px;
            font: 400 19px/1.6 Inter, sans-serif;
            color: var(--text);
        }

        .ty-wrap p b {
            font-weight: 500;
            color: var(--primary);
        }

        .ty-btns {
            display: flex;
            gap: 24px;
            justify-content: center;
            margin-top: 34px;
            flex-wrap: wrap;
        }

        .ty-btns a {
            display: inline-grid;
            place-items: center;
            width: 296px;
            height: 55px;
            border-radius: 4px;
            font: 500 20px Inter, sans-serif;
        }

        .ty-btns .o {
            background: #fff;
            color: #111;
            border: 1px solid #111;
        }

        .ty-btns .o:hover {
            background: var(--bg);
        }

        .ty-btns .g {
            background: var(--primary);
            color: #fff;
        }

        .ty-btns .g:hover {
            background: var(--secondary);
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .ty-wrap {
                margin: 12px auto 24px;
                padding: 22px 16px 28px;
                border-radius: 10px;
            }

            .ty-art {
                width: 210px;
                max-width: 70%;
                margin-bottom: 4px;
            }

            .ty-wrap h1 {
                margin: 0 0 8px;
                font-size: 22px;
                line-height: 1.3;
            }

            .ty-wrap p {
                font-size: 14.5px;
                line-height: 1.6;
                margin-bottom: 4px;
            }

            .ty-btns {
                flex-direction: column;
                gap: 10px;
                margin-top: 22px;
            }

            .ty-btns a {
                width: 100%;
                height: 46px;
                font-size: 15.5px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="ty-wrap">
        <svg class="ty-art" viewBox="0 0 300 220" aria-hidden="true">
            <defs>
                <radialGradient id="tyg" cx="35%" cy="30%" r="80%">
                    <stop offset="0" stop-color="#4ADE3C" />
                    <stop offset="1" stop-color="#1FA82A" />
                </radialGradient>
            </defs>
            <circle cx="150" cy="112" r="48" fill="url(#tyg)" />
            <path d="M126 112l17 17 31-33" fill="none" stroke="#fff" stroke-width="9" stroke-linecap="round"
                stroke-linejoin="round" />
            <g fill="#2FBF35">
                <circle cx="14" cy="22" r="7" />
                <circle cx="58" cy="30" r="4" />
                <circle cx="82" cy="12" r="3" />
                <circle cx="46" cy="52" r="3.5" />
                <circle cx="22" cy="68" r="7" />
                <circle cx="12" cy="95" r="2.5" />
                <circle cx="60" cy="86" r="3" />
                <circle cx="52" cy="128" r="3" />
                <circle cx="62" cy="158" r="4.5" />
                <circle cx="145" cy="186" r="4" />
                <circle cx="120" cy="12" r="2" />
                <circle cx="160" cy="10" r="4" />
                <circle cx="240" cy="30" r="4" />
                <circle cx="235" cy="64" r="3" />
                <circle cx="262" cy="112" r="2.5" />
                <circle cx="248" cy="148" r="4" />
                <circle cx="262" cy="170" r="2" />
                <circle cx="288" cy="205" r="7" />
                <circle cx="215" cy="198" r="3" />
                <circle cx="178" cy="152" r="2" />
                <circle cx="195" cy="40" r="2" />
            </g>
        </svg>

        <h1>Thank you for your purchase</h1>
        <p>We've received your order will ship in 2-3 business days.</p>
        <p>Your order number is <b>#{{ $order->code }}</b></p>

        <div class="ty-btns">
            <a class="o" href="{{ route('account.orders.show', $order->code) }}">View order</a>
            <a class="g" href="{{ url('/') }}">Continue Shopping</a>
        </div>
    </div>

    @if ($order->created_at && $order->created_at->gt(now()->subHour()))
        @php
            $trkProducts = \App\Models\Product::with('brand')
                ->whereIn('id', $order->items->pluck('product_id')->filter())
                ->get()->keyBy('id');
            $trkItems = $order->items->map(function ($i) use ($trkProducts) {
                $b = $trkProducts->get($i->product_id)?->brand;

                return [
                    'id' => $i->product_id,
                    'name' => $i->product_name,
                    'price' => $i->unit_price,
                    'qty' => $i->quantity,
                    'brand' => collect([$b?->name, filled($b?->sold_by) ? 'Sold by: ' . $b->sold_by : null])->filter()->implode(' | '),
                ];
            })->values();
            $trkExtra = [
                'shipping' => (float) $order->shipping_total,
                'tax' => 0,
                'coupon' => (string) ($order->coupon_code ?: ''),
                'affiliation' => \App\Models\SiteSetting::current()->site_name,
            ];
        @endphp
        <script>
             if (window.trk) { trk.purchase(@json($order->code), @json($trkItems), {{ (float) $order->total }}, @json($trkExtra)); }
        </script>
    @endif
@endsection