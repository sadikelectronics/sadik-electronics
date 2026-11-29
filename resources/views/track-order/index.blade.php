@extends('layouts.store')

@section('title', 'Track your order | ' . \App\Models\SiteSetting::current()->site_name)

@section('content')
    <style>
        .tk {
            max-width: 720px;
            margin: 0 auto;
            padding: 32px 16px 56px;
            color: #1F2937;
        }

        .tk h1 {
            font: 700 28px/1.2 'Plus Jakarta Sans', Inter, sans-serif;
            color: #134E4A;
            margin: 0 0 6px;
        }

        .tk-lead {
            color: #6B7280;
            margin: 0 0 22px;
        }

        .tk-card {
            background: #fff;
            border: 1px solid #D6E3E0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .tk-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .tk-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .tk-field input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #D6E3E0;
            border-radius: 6px;
            font: inherit;
            background: #F7FAF9;
        }

        .tk-field input:focus {
            outline: 2px solid #0F766E;
            outline-offset: 1px;
            background: #fff;
        }

        .tk-btn {
            height: 46px;
            padding: 0 26px;
            border: 0;
            border-radius: 6px;
            background: #FF5722;
            color: #fff;
            font: 700 15px Inter, sans-serif;
            cursor: pointer;
        }

        .tk-btn:hover {
            background: #E64A19;
        }

        .tk-err {
            margin-top: 14px;
            padding: 11px 14px;
            border-radius: 6px;
            background: #FEF2F2;
            color: #B91C1C;
            font-size: 14px;
            border: 1px solid #FECACA;
        }

        .tk-hint {
            margin-top: 12px;
            font-size: 13px;
            color: #6B7280;
        }

        .tk-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .tk-code {
            font: 700 20px 'Plus Jakarta Sans', Inter, sans-serif;
            color: #134E4A;
        }

        .tk-sub {
            font-size: 13px;
            color: #6B7280;
            margin-top: 3px;
        }

        .tk-badge {
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 13px;
            font-weight: 700;
            color: #0F766E;
            background: #E6F4F1;
        }

        .tk-badge.bad {
            color: #B91C1C;
            background: #FEE2E2;
        }

        .tk-alert {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .tk-alert.warn {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            color: #92400E;
        }

        .tk-alert.bad {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #B91C1C;
        }

        .tk-steps {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .tk-step {
            position: relative;
            display: flex;
            gap: 14px;
            padding-bottom: 22px;
        }

        .tk-step:last-child {
            padding-bottom: 0;
        }

        .tk-step::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 32px;
            bottom: 0;
            width: 2px;
            background: #D6E3E0;
        }

        .tk-step:last-child::before {
            display: none;
        }

        .tk-step.done::before {
            background: #0F766E;
        }

        .tk-dot {
            flex: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #fff;
            border: 2px solid #D6E3E0;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        .tk-step.done .tk-dot {
            background: #0F766E;
            border-color: #0F766E;
        }

        .tk-step.current .tk-dot {
            box-shadow: 0 0 0 5px rgba(15, 118, 110, .18);
        }

        .tk-dot svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .tk-step:not(.done) .tk-dot svg {
            display: none;
        }

        .tk-st {
            font-weight: 700;
            padding-top: 4px;
        }

        .tk-step:not(.done) .tk-st {
            color: #9CA3AF;
            font-weight: 600;
        }

        .tk-tx {
            font-size: 13.5px;
            color: #6B7280;
            margin-top: 2px;
        }

        .tk-step:not(.done) .tk-tx {
            color: #B8BEC8;
        }

        .tk-at {
            font-size: 12.5px;
            color: #0F766E;
            font-weight: 600;
            margin-top: 3px;
        }

        .tk-h2 {
            font: 700 16px 'Plus Jakarta Sans', Inter, sans-serif;
            margin: 0 0 12px;
        }

        .tk-item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-top: 1px solid #EEF3F2;
            font-size: 14.5px;
        }

        .tk-item:first-of-type {
            border-top: 0;
        }

        .tk-item span:last-child {
            color: #6B7280;
            flex: none;
        }

        .tk-sum {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 14.5px;
        }

        .tk-sum.total {
            border-top: 1px solid #D6E3E0;
            margin-top: 8px;
            padding-top: 12px;
            font-weight: 700;
            font-size: 16px;
        }

        .tk-sum.due b {
            color: #FF5722;
        }

        #tk-result {
            scroll-margin-top: 16px;
        }

        .tk-sum {
            gap: 14px;
        }

        .tk-sum span:first-child {
            flex: none;
        }

        .tk-sum span:last-child {
            text-align: right;
        }

        @media (max-width: 640px) {
            .tk {
                padding: 20px 14px 40px;
            }

            .tk h1 {
                font-size: 23px;
            }

            .tk-lead {
                font-size: 14.5px;
                margin-bottom: 16px;
            }

            .tk-card {
                padding: 16px;
                border-radius: 10px;
                margin-bottom: 14px;
            }

            .tk-form {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .tk-field input {
                font-size: 16px;
            }

            /* stops iPhone zooming in on focus */
            .tk-btn {
                width: 100%;
            }

            .tk-head {
                flex-direction: column;
                gap: 10px;
            }

            .tk-code {
                font-size: 18px;
            }

            .tk-step {
                gap: 12px;
                padding-bottom: 20px;
            }

            .tk-item {
                font-size: 14px;
            }

            .tk-sum.stack {
                flex-direction: column;
                gap: 2px;
            }

            .tk-sum.stack span:last-child {
                text-align: left;
                color: #6B7280;
                font-size: 13.5px;
            }
        }
    </style>

    <div class="tk">
        <h1>Track your order</h1>
        <p class="tk-lead">Enter your order code and the phone number you used when ordering.</p>

        <div class="tk-card">
            <form method="POST" action="{{ route('track.order.search') }}" class="tk-form">
                @csrf
                <div class="tk-field">
                    <label for="tk-code">Order code</label>
                    <input id="tk-code" name="code" type="text" placeholder="e.g. SE123456" autocomplete="off"
                        autocapitalize="characters" spellcheck="false" value="{{ old('code', request('code')) }}" required>
                </div>
                <div class="tk-field">
                    <label for="tk-phone">Phone number</label>
                    <input id="tk-phone" name="phone" type="tel" placeholder="01XXXXXXXXX" inputmode="tel"
                        value="{{ old('phone', request('phone')) }}" required>
                </div>
                <button class="tk-btn" type="submit">Track order</button>
            </form>

            @if ($errors->any())
                <div class="tk-err">{{ $errors->first() }}</div>
            @else
                <div class="tk-hint">You can find the order code on the order confirmation page.</div>
            @endif
        </div>

        @if ($order)
            <div class="tk-card" id="tk-result">
                <div class="tk-head">
                    <div>
                        <div class="tk-code">{{ $order['code'] }}</div>
                        <div class="tk-sub">Placed on {{ $order['placed'] }}</div>
                    </div>
                    <span class="tk-badge {{ $order['cancelled'] ? 'bad' : '' }}">{{ $order['statusLabel'] }}</span>
                </div>

                @if ($order['cancelled'])
                    <div class="tk-alert bad">
                        This order was cancelled{{ $order['cancelledAt'] ? ' on ' . $order['cancelledAt'] : '' }}.
                        If you think this is a mistake, please contact us.
                    </div>
                @else
                    @if ($order['notice'])
                        <div class="tk-alert warn">{{ $order['notice'] }}</div>
                    @endif

                    <ol class="tk-steps">
                        @foreach ($order['steps'] as $s)
                            <li class="tk-step {{ $s['done'] ? 'done' : '' }} {{ $s['current'] ? 'current' : '' }}">
                                <div class="tk-dot"><svg viewBox="0 0 24 24">
                                        <path d="M5 12.5l4.5 4.5L19 7.5" />
                                    </svg></div>
                                <div>
                                    <div class="tk-st">{{ $s['title'] }}</div>
                                    <div class="tk-tx">{{ $s['text'] }}</div>
                                    @if ($s['at'])
                                        <div class="tk-at">{{ $s['at'] }}</div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="tk-card">
                <h2 class="tk-h2">Items</h2>
                @foreach ($order['items'] as $i)
                    <div class="tk-item"><span>{{ $i['name'] }}</span><span>× {{ $i['qty'] }}</span></div>
                @endforeach

                <div style="margin-top:14px">
                    @if ($order['deliveryType'])
                        <div class="tk-sum stack"><span>Delivery</span><span>{{ $order['deliveryType'] }}</span></div>
                    @endif
                    @if ($order['paid'] > 0)
                        <div class="tk-sum"><span>Paid</span><span>৳ {{ number_format($order['paid']) }}</span></div>
                    @endif
                    @if ($order['due'] > 0 && $order['paid'] > 0)
                        <div class="tk-sum due"><span>Due on delivery</span><b>৳ {{ number_format($order['due']) }}</b></div>
                    @endif
                    <div class="tk-sum total"><span>Total</span><span>৳ {{ number_format($order['total']) }}</span></div>
                </div>
            </div>
        @endif
    </div>

    @if ($order)
        <script>
            document.getElementById('tk-result')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        </script>
    @endif
@endsection