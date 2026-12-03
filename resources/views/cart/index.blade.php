                                    @extends('layouts.store')

@section('title', 'Shopping Cart — ' . \App\Models\SiteSetting::current()->site_name)

@push('styles')
    <style>
        .ct-wrap {
            padding: 22px 0 40px;
        }

        .ct-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 480px;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
        }

        /* ---------- left: cart ---------- */
        .ct-main {
            padding: 22px 26px 26px;
            display: flex;
            flex-direction: column;
            min-height: 520px;
        }

        .ct-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 18px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            font: 800 28px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .ct-title svg {
            width: 38px;
            height: 38px;
            stroke: var(--primary);
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .ct-head,
        .ct-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 120px 170px 130px;
            gap: 14px;
            align-items: start;
        }

        .ct-head {
            padding: 0 6px 10px;
            color: var(--muted);
            font: 500 15px Inter, sans-serif;
            text-align: center;
        }

        .ct-head span:first-child {
            text-align: left;
            padding-left: 70px;
        }

        .ct-row {
            padding: 18px 6px;
            border-top: 1px solid var(--border);
        }

        .ct-row:first-of-type {
            border-top: 0;
        }

        .ct-prod {
            display: flex;
            gap: 16px;
            min-width: 0;
        }

        .ct-img {
            flex: 0 0 120px;
            height: 120px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .ct-img img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .ct-info {
            min-width: 0;
        }

        .ct-name {
            font: 600 16px/1.45 Inter, sans-serif;
            color: var(--text);
            display: block;
        }

        .ct-name:hover {
            color: var(--primary);
        }

        .ct-meta {
            margin-top: 6px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .ct-out {
            display: inline-block;
            margin-top: 6px;
            background: #FEE2E2;
            color: #B91C1C;
            border-radius: 99px;
            padding: 2px 10px;
            font: 600 12px Inter, sans-serif;
        }

        .ct-install {
            margin-top: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .ct-install label {
            font: 600 13.5px Inter, sans-serif;
            color: var(--text);
        }

        .ct-install select {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 7px 10px;
            font: 500 13.5px Inter, sans-serif;
            color: var(--text);
            background: #fff;
            max-width: 100%;
        }

        .ct-install select:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .ct-install-note {
            font-size: 13px;
            color: var(--primary);
            font-weight: 600;
        }

        .ct-price {
            text-align: center;
            padding-top: 4px;
        }

        .ct-price b {
            display: block;
            font: 700 17px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .ct-price s {
            display: block;
            color: var(--muted);
            font-size: 13.5px;
            margin-top: 2px;
        }

        .ct-qtywrap {
            display: flex;
            justify-content: center;
            padding-top: 0;
        }

        .ct-qty {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: 5px;
            background: #fff;
        }

        .ct-qty button {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 0;
            background: color-mix(in srgb, var(--primary) 14%, #fff);
            color: var(--primary);
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            display: grid;
            place-items: center;
            padding: 0;
        }

        .ct-qty button:hover {
            background: var(--primary);
            color: #fff;
        }

        .ct-qty input {
            width: 44px;
            border: 0;
            text-align: center;
            font: 600 17px Inter, sans-serif;
            color: var(--text);
            background: transparent;
        }

        .ct-qty input:focus {
            outline: none;
        }

        .ct-sub {
            text-align: center;
            padding-top: 4px;
            font: 800 19px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .ct-sub small {
            display: block;
            margin-top: 4px;
            font: 500 12.5px Inter, sans-serif;
            color: var(--muted);
        }

        .ct-del {
            margin: 14px auto 0;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 0;
            background: #FDE8E8;
            color: #DC2626;
            display: grid;
            place-items: center;
            cursor: pointer;
            padding: 0;
        }

        .ct-del:hover {
            background: #DC2626;
            color: #fff;
        }

        .ct-del svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .ct-back {
            margin-top: auto;
            padding-top: 24px;
        }

        .ct-back a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font: 600 16px Inter, sans-serif;
        }

        .ct-back a:hover {
            text-decoration: underline;
        }

        .ct-back svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ---------- right: summary ---------- */
        .ct-side {
            background: #F3F4F6;
            padding: 26px 26px 28px;
        }

        .ct-side h2 {
            margin: 0 0 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            font: 800 28px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .ct-side h3 {
            margin: 18px 0 12px;
            font: 600 20px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .ct-side p.hint {
            margin: 0 0 12px;
            font-size: 16px;
            color: var(--text);
        }

        .ct-apply {
            display: flex;
            gap: 12px;
        }

        .ct-apply input {
            flex: 1;
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0 16px;
            height: 56px;
            font: 400 16px Inter, sans-serif;
            background: #fff;
        }

        .ct-apply input:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .ct-apply button {
            flex: 0 0 auto;
            min-width: 120px;
            height: 56px;
            border: 0;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font: 600 16px Inter, sans-serif;
            cursor: pointer;
        }

        .ct-apply button:hover {
            background: var(--secondary);
        }

        .ct-sums {
            margin-top: 22px;
        }

        .ct-sums div {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 9px 0;
            font: 500 19px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .ct-sums div b {
            font-weight: 500;
        }

        .ct-sums .green b {
            color: var(--primary);
        }

        .ct-sums .total {
            margin-top: 8px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            font-weight: 700;
        }

        .ct-sums .total b {
            font-weight: 700;
            color: var(--primary);
        }

        .ct-checkout {
            margin-top: 22px;
            display: block;
            width: 100%;
            height: 72px;
            border: 0;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font: 700 28px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
        }

        .ct-checkout:hover {
            background: var(--secondary);
        }

        /* ---------- empty ---------- */
        .ct-empty {
            margin: auto;
            text-align: center;
            padding: 30px 10px 40px;
        }

        .ct-empty svg {
            width: 260px;
            max-width: 70%;
            height: auto;
        }

        .ct-empty h3 {
            margin: 16px 0 10px;
            font: 700 32px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .ct-empty p {
            margin: 0 auto 28px;
            max-width: 720px;
            font: 400 17px/1.7 Inter, sans-serif;
            color: var(--text);
        }

        .ct-empty a {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            border-radius: 4px;
            padding: 15px 70px;
            font: 500 18px Inter, sans-serif;
        }

        .ct-empty a:hover {
            background: var(--secondary);
        }

        /* ---------- offers ---------- */
        .ct-offers h2 {
            margin: 38px 0 18px;
            font: 700 26px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .ct-cards {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
        }

        .ct-card {
            position: relative;
            background: #fff;
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 2px 10px rgba(15, 40, 36, .08);
            transition: box-shadow .15s;
        }

        .ct-card:hover {
            box-shadow: 0 8px 22px rgba(15, 40, 36, .14);
        }

        .ct-ctop {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            min-height: 32px;
        }

        .ct-off {
            background: var(--primary);
            color: #fff;
            border-radius: 99px;
            padding: 4px 11px;
            font: 700 14px Inter, sans-serif;
        }

        .ct-icons {
            display: flex;
            gap: 8px;
            margin-left: auto;
            position: relative;
            z-index: 2;
        }

        .ct-icons button {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: #fff;
            color: #6B7280;
            display: grid;
            place-items: center;
            cursor: pointer;
            padding: 0;
            transition: .15s;
        }

        .ct-icons button:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .ct-icons svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .ct-icons button.on,
        .ct-icons button.on:hover {
            background: #FFF3EE;
            border-color: var(--accent);
            color: var(--accent);
        }

        .ct-icons button.on svg {
            fill: currentColor;
        }

        .ct-cimg {
            position: relative;
            height: 190px;
            margin: 2px 0 12px;
            overflow: hidden;
        }

        .ct-cimg img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .ct-cname {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font: 500 16px/1.5 Inter, sans-serif;
            color: var(--text);
            min-height: 48px;
        }

        .ct-cprice {
            margin-top: 6px;
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 10px;
        }

        .ct-cprice b {
            font: 800 22px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .ct-cprice s {
            color: var(--muted);
            font-size: 14.5px;
        }

        .ct-stars {
            display: flex;
            align-items: center;
            gap: 2px;
            margin-top: 6px;
            color: var(--muted);
            font-size: 14px;
        }

        .ct-stars svg {
            width: 15px;
            height: 15px;
            fill: #D1D5DB;
            stroke: none;
        }

        .ct-stars svg.on {
            fill: #F59E0B;
        }

        .ct-stars span {
            margin-left: 6px;
        }

        .ct-link {
            position: absolute;
            inset: 0;
            border-radius: 12px;
            z-index: 1;
        }

        .ct-toast {
            position: fixed;
            left: 50%;
            bottom: 28px;
            transform: translate(-50%, 20px);
            background: #111827;
            color: #fff;
            padding: 11px 20px;
            border-radius: 8px;
            font: 500 14.5px Inter, sans-serif;
            opacity: 0;
            pointer-events: none;
            transition: .2s;
            z-index: 80;
        }

        .ct-toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        @media (max-width: 1250px) {
            .ct-cards {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1100px) {
            .ct-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .ct-wrap {
                padding: 12px 0 24px;
            }

            .ct-head {
                display: none;
            }

            /* cart */
            .ct-main {
                padding: 16px 14px 18px;
                min-height: 0;
            }

            .ct-title {
                gap: 8px;
                margin: 0 0 6px;
                padding-bottom: 12px;
                font-size: 20px;
            }

            .ct-title svg {
                width: 28px;
                height: 28px;
            }

            /* each product = a small card: details / price + quantity / subtotal + delete */
            .ct-row {
                grid-template-columns: minmax(0, 1fr) auto;
                gap: 10px 12px;
                align-items: center;
                padding: 14px 0;
            }

            .ct-prod {
                grid-column: 1 / -1;
                gap: 12px;
            }

            .ct-img {
                flex: 0 0 84px;
                height: 84px;
                border-radius: 8px;
            }

            .ct-name {
                font-size: 14px;
                line-height: 1.4;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .ct-meta {
                margin-top: 4px;
                font-size: 12px;
            }

            .ct-out {
                font-size: 11px;
                padding: 2px 8px;
            }

            .ct-install {
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
                margin-top: 8px;
            }

            .ct-install label {
                font-size: 12.5px;
            }

            .ct-install select {
                width: 100%;
                padding: 6px 8px;
                font-size: 13px;
            }

            .ct-install-note {
                font-size: 12px;
            }

            .ct-price {
                display: flex;
                align-items: baseline;
                gap: 8px;
                padding: 0;
                text-align: left;
            }

            .ct-price b {
                display: inline;
                font-size: 14px;
            }

            .ct-price s {
                display: inline;
                margin: 0;
                font-size: 12px;
            }

            .ct-qtywrap {
                justify-content: flex-end;
            }

            .ct-qty {
                gap: 3px;
                padding: 2px;
            }

            .ct-qty button {
                width: 26px;
                height: 26px;
                font-size: 16px;
            }

            .ct-qty input {
                width: 28px;
                font-size: 14px;
            }

            .ct-row>div:last-child {
                grid-column: 1 / -1;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-top: 10px;
                border-top: 1px dashed var(--border);
            }

            .ct-sub {
                display: flex;
                align-items: baseline;
                gap: 8px;
                padding: 0;
                text-align: left;
                font-size: 15px;
            }

            .ct-sub::before {
                content: 'Subtotal:';
                display: inline;
                margin: 0;
                font: 500 12.5px Inter, sans-serif;
                color: var(--muted);
            }

            .ct-del {
                margin: 0;
                width: 28px;
                height: 28px;
            }

            .ct-del svg {
                width: 14px;
                height: 14px;
            }

            .ct-back {
                padding-top: 14px;
            }

            .ct-back a {
                font-size: 14px;
            }

            /* order summary */
            .ct-side {
                padding: 18px 14px 22px;
            }

            .ct-side h2 {
                margin: 0 0 12px;
                padding-bottom: 12px;
                font-size: 20px;
            }

            .ct-side h3 {
                margin: 14px 0 8px;
                font-size: 16px;
            }

            .ct-side p.hint {
                margin: 0 0 8px;
                font-size: 14px;
            }

            .ct-apply {
                gap: 8px;
            }

            .ct-apply input {
                height: 46px;
                padding: 0 12px;
                font-size: 15px;
            }

            .ct-apply button {
                min-width: 88px;
                height: 46px;
                font-size: 15px;
            }

            .ct-sums {
                margin-top: 16px;
            }

            .ct-sums div {
                padding: 6px 0;
                font-size: 15px;
            }

            .ct-sums .total {
                margin-top: 6px;
                padding-top: 12px;
            }

            .ct-checkout {
                margin-top: 16px;
                height: 52px;
                font-size: 18px;
            }

            /* offer products */
            .ct-offers h2 {
                margin: 26px 0 12px;
                font-size: 20px;
            }

            .ct-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .ct-card {
                padding: 10px;
                border-radius: 10px;
            }

            .ct-ctop {
                min-height: 28px;
            }

            .ct-off {
                padding: 3px 8px;
                font-size: 12px;
            }

            .ct-icons {
                gap: 5px;
            }

            .ct-icons button {
                width: 28px;
                height: 28px;
            }

            .ct-icons svg {
                width: 14px;
                height: 14px;
            }

            .ct-cimg {
                height: 130px;
                margin: 2px 0 8px;
            }

            .ct-cname {
                min-height: 38px;
                font-size: 13px;
                line-height: 1.45;
            }

            .ct-cprice {
                gap: 6px;
                margin-top: 4px;
            }

            .ct-cprice b {
                font-size: 16px;
            }

            .ct-cprice s {
                font-size: 12px;
            }

            .ct-stars {
                margin-top: 4px;
                font-size: 12px;
            }

            .ct-stars svg {
                width: 13px;
                height: 13px;
            }

            .ct-toast {
                bottom: 90px;
            }
        }
    </style>
@endpush

@section('content')
        @php
    $money = fn($n) => '৳' . number_format($n);
    $wishedIds = \App\Models\Wishlist::idsFor();
        @endphp

        <div class="ct-wrap">
            <div class="ct-grid">

                {{-- ============ Left: items ============ --}}
                <div class="ct-main">
                    <h1 class="ct-title">
                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="20" r="1.6" />
                            <circle cx="18" cy="20" r="1.6" />
                            <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
                            <path d="M12.5 7v5M10 9.5h5" />
                        </svg>
                        Shopping Cart ({{ $totals['items'] }})
                    </h1>

                    @if (count($lines))
                        <div class="ct-head">
                            <span>Products details</span>
                            <span>Price</span>
                            <span>Quantity</span>
                            <span>Subtotal</span>
                        </div>

                        @foreach ($lines as $line)
                            <div class="ct-row" data-key="{{ $line['key'] }}" data-pid="{{ $line['product_id'] }}"
                                data-name="{{ $line['name'] }}" data-price="{{ $line['price'] }}" data-qty="{{ $line['quantity'] }}"
                                data-brand="{{ collect([$line['brand'] ?? '', filled($line['sold_by'] ?? '') ? 'Sold by: ' . $line['sold_by'] : ''])->filter()->implode(' | ') }}">
                                <div class="ct-prod">
                                    <a class="ct-img" href="{{ $line['url'] }}">
                                        @if ($line['image'])
                                            <img src="{{ $line['image'] }}" alt="" loading="lazy">
                                        @endif
                                    </a>

                                    <div class="ct-info">
                                        <a class="ct-name notranslate" translate="no" href="{{ $line['url'] }}">{{ $line['name'] }}</a>

                                        @php
                                            $meta = array_filter([
                                                $line['brand'] ? 'Brand: ' . $line['brand'] : null,
                                                !empty($line['sold_by']) ? 'Sold by: ' . $line['sold_by'] : null,
                                                $line['variant'] ?: null,
                                            ]);
                                        @endphp
                                        @if (count($meta))
                                            <div class="ct-meta">{{ implode('  |  ', $meta) }}</div>
                                        @endif

                                        @unless ($line['in_stock'])
                                            <span class="ct-out">Out of stock</span>
                                        @endunless

                                        @if (count($line['install_options']))
                                            <div class="ct-install">
                                                <label for="inst-{{ $line['key'] }}">Installation</label>
                                                <select id="inst-{{ $line['key'] }}" class="js-install">
                                                    <option value="">No installation</option>
                                                    @foreach ($line['install_options'] as $opt)
                                                        <option value="{{ $opt['id'] }}" @selected($line['install_id'] === $opt['id'])>
                                                            {{ $opt['name'] }} — {{ $money($opt['charge']) }} / unit
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($line['install_total'] > 0)
                                                    <span class="ct-install-note">+ {{ $money($line['install_total']) }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="ct-price">
                                    <b>{{ $money($line['price']) }}</b>
                                    @if ($line['onSale'])<s>{{ $money($line['regular']) }}</s>@endif
                                </div>

                                <div class="ct-qtywrap">
                                    <div class="ct-qty">
                                        <button type="button" class="js-minus" aria-label="Decrease">−</button>
                                        <input type="text" inputmode="numeric" value="{{ $line['quantity'] }}" class="js-qty"
                                            aria-label="Quantity">
                                        <button type="button" class="js-plus" aria-label="Increase">+</button>
                                    </div>
                                </div>

                                <div>
                                    <div class="ct-sub">
                                        {{ $money($line['subtotal']) }}
                                    </div>
                                    <button type="button" class="ct-del js-remove" aria-label="Remove">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M3 6h18" />
                                            <path d="M8 6V4h8v2" />
                                            <path d="M19 6l-1 14H6L5 6" />
                                            <path d="M10 11v6M14 11v6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="ct-empty">
                            <svg viewBox="0 0 262 230" aria-hidden="true">
                                <rect x="6" y="18" width="250" height="192" rx="62" fill="#C7DDD8" />
                                <path d="M131 98 L100 46" stroke="#0F766E" stroke-width="13" stroke-linecap="round" />
                                <path d="M131 98 L100 46" stroke="#3F8F80" stroke-width="8" stroke-linecap="round" />
                                <path d="M64 120h134l-19 78a8 8 0 0 1-8 6H91a8 8 0 0 1-8-6z" fill="#86B5A8" stroke="#0F766E"
                                    stroke-width="3" stroke-linejoin="round" />
                                <rect x="50" y="96" width="162" height="28" rx="5" fill="#3F8F80" stroke="#0F766E"
                                    stroke-width="3" />
                                <circle cx="131" cy="110" r="14" fill="#86B5A8" stroke="#0F766E" stroke-width="3" />
                                <path d="M106 142v42M131 142v42M156 142v42" stroke="#0F766E" stroke-width="8"
                                    stroke-linecap="round" />
                                <rect x="150" y="26" width="64" height="46" rx="10" fill="#86B5A8" stroke="#0F766E"
                                    stroke-width="3" />
                                <path d="M168 72l-8 14 20-14z" fill="#86B5A8" stroke="#0F766E" stroke-width="3"
                                    stroke-linejoin="round" />
                                <text x="182" y="62" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-size="30"
                                    font-weight="800" fill="#0F766E">0</text>
                            </svg>
                            <h3>Your cart is currently empty.</h3>
                            <p>Before proceed to checkout you must add some products to your shopping cart. You will find a lot of
                                interesting products on our "Shop" page.</p>
                            <a href="{{ url('/') }}">Return to shop</a>
                        </div>
                    @endif

                    @if (count($lines))
                        <div class="ct-back">
                            <a href="{{ url('/') }}">
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 12H5M12 19l-7-7 7-7" />
                                </svg>
                                Continue shopping
                            </a>
                        </div>
                    @endif
                </div>

                {{-- ============ Right: order summary ============ --}}
                <aside class="ct-side">
                    <h2>Order Summary</h2>

                    @php $coupon = app(\App\Services\CouponService::class)->applied($lines); @endphp
                    <h3>Apply discount code</h3>
                    <div class="ct-apply">
                        <input type="text" placeholder="Enter discount code" id="ct-code" value="{{ $coupon['code'] ?? '' }}"
                            @readonly($coupon)>
                        <button type="button" id="ct-code-btn">{{ $coupon ? 'Remove' : 'Apply' }}</button>
                    </div>
                    @if ($coupon)
                        <p class="hint" style="margin:10px 0 0;color:var(--primary)">
                            {{ $coupon['code'] }} applied (−{{ $money($totals['coupon_discount']) }}).
                        </p>
                    @endif

                    <h3>Use reward points</h3>
                    <p class="hint">You have {{ number_format((int) (auth('customer')->user()?->points ?? 0)) }} club points
                        available.</p>
                    <div class="ct-apply">
                        <input type="text" inputmode="numeric" placeholder="Enter reward amount" id="ct-points"
                            value="{{ $totals['points_used'] ?: '' }}">
                        <button type="button" id="ct-points-apply">{{ $totals['points_used'] ? 'Update' : 'Apply' }}</button>
                    </div>
                    @if ($totals['points_used'])
                        <p class="hint" style="margin:10px 0 0;color:var(--primary)">
                            {{ number_format($totals['points_used']) }} points applied (−{{ $money($totals['points']) }}).
                            <a href="#" id="ct-points-remove" style="text-decoration:underline">Remove</a>
                        </p>
                    @endif

                    <div class="ct-sums">
                        <div class="green"><span>Subtotal ({{ $totals['items'] }}):</span>
                            <b>{{ $money($totals['subtotal']) }}</b>
                        </div>
                        <div><span>Discount:</span> <b>{{ $money($totals['discount']) }}</b></div>
                        <div><span>Points Discount:</span> <b>{{ $money($totals['points']) }}</b></div>
                        @if ($totals['installation'] > 0)
                            <div><span>Installation:</span> <b>{{ $money($totals['installation']) }}</b></div>
                        @endif
                        <div><span>Shipping:</span> <b>will be added</b></div>
                        <div class="total"><span>Total:</span> <b>{{ $money($totals['total']) }}</b></div>
                    </div>

                    <button type="button" class="ct-checkout" onclick="window.location.href='{{ route('checkout.index') }}'"
                        @disabled(!count($lines))>Checkout</button>
                </aside>
            </div>

            {{-- ============ Offer products ============ --}}
            @if (count($offers))
                <section class="ct-offers">
                    <h2>Offer products only for you</h2>

                    <div class="ct-cards">
                        @foreach ($offers as $item)
                            <article class="ct-card">
                                <a class="ct-link" href="{{ $item['url'] }}" aria-label="{{ $item['name'] }}"></a>

                                <div class="ct-ctop">
                                    @if ($item['discount'] > 0)<span class="ct-off">-{{ $item['discount'] }}%</span>@endif

                                    <div class="ct-icons">
                                        @if ($item['in_stock'])
                                            <button type="button" class="js-offer-add" data-product="{{ $item['id'] }}"
                                                data-variation="{{ $item['variation_id'] }}" data-name="{{ $item['name'] }}"
                                                data-price="{{ $item['price'] }}" aria-label="Add to cart">
                                                <svg viewBox="0 0 24 24">
                                                    <circle cx="9" cy="20" r="1.5" />
                                                    <circle cx="18" cy="20" r="1.5" />
                                                    <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
                                                </svg>
                                            </button>
                                        @endif
                                        <button type="button" class="js-wish {{ in_array($item['id'], $wishedIds) ? 'on' : '' }}"
                                            data-product="{{ $item['id'] }}" aria-label="Add to wishlist">
                                            <svg viewBox="0 0 24 24">
                                                <path
                                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="ct-cimg">
                                    @if ($item['image'])<img src="{{ $item['image'] }}" alt="" loading="lazy">@endif
                                </div>

                                <span class="ct-cname notranslate" translate="no">{{ $item['name'] }}</span>

                                <div class="ct-cprice">
                                    <b>{{ $money($item['price']) }}</b>
                                    @if ($item['onSale'])<s>{{ $money($item['regular']) }}</s>@endif
                                </div>

                                <div class="ct-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="{{ $i <= round($item['rating']) ? 'on' : '' }}" viewBox="0 0 24 24">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                        </svg>
                                    @endfor
                                    <span>({{ $item['reviews'] }})</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div class="ct-toast" id="ct-toast"></div>

        @php
            $trkItems = collect($lines)->map(fn($l) => [
                'id' => $l['product_id'],
                'name' => $l['name'],
                'price' => $l['price'],
                'qty' => $l['quantity'],
                'brand' => collect([$l['brand'] ?? '', filled($l['sold_by'] ?? '') ? 'Sold by: ' . $l['sold_by'] : ''])->filter()->implode(' | '),
            ])->values();
        @endphp
        @if ($trkItems->isNotEmpty())
            <script>
                if (window.trk) { trk.viewCart(@json($trkItems)); }
            </script>
        @endif
        <script>
            (function () {
                var CSRF = '{{ csrf_token() }}';
                var BASE = '{{ url('/cart') }}';
                var toast = document.getElementById('ct-toast'), timer;

                window.ctToast = function (msg) {
                    toast.textContent = msg;
                    toast.classList.add('show');
                    clearTimeout(timer);
                    timer = setTimeout(function () { toast.classList.remove('show'); }, 2200);
                };

                function send(url, method, body) {
                    return fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                        body: body ? JSON.stringify(body) : undefined
                    }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; }); });
                }

                function hardReload() { window.location.reload(); }
                function reload() { refresh(); }

                /* Re-draw the cart area from the server without a page reload */
                function refresh() {
                    return fetch(window.location.href, { headers: { 'Accept': 'text/html' }, credentials: 'same-origin' })
                        .then(function (r) { return r.text(); })
                        .then(function (html) {
                            var doc = new DOMParser().parseFromString(html, 'text/html');
                            var fresh = doc.querySelector('.ct-wrap');
                            var cur = document.querySelector('.ct-wrap');
                            if (!fresh || !cur) { hardReload(); return; }

                            cur.innerHTML = fresh.innerHTML;

                            // header cart count (everything except the compare badge)
                            var a = document.querySelectorAll('.sx-badge:not([data-compare-count])');
                            var b = doc.querySelectorAll('.sx-badge:not([data-compare-count])');
                            a.forEach(function (el, i) {
                                if (!b[i]) return;
                                el.textContent = b[i].textContent;
                                if (b[i].hasAttribute('hidden')) { el.setAttribute('hidden', ''); } else { el.removeAttribute('hidden'); }
                            });

                            init();
                        })
                        .catch(hardReload);
                }

                function setQty(row, qty) {
                    qty = Math.max(1, Math.min(99, parseInt(qty, 10) || 1));
                    send(BASE + '/' + row.dataset.key, 'PATCH', { quantity: qty }).then(function (res) {
                        if (res.ok) { reload(); } else { ctToast('Could not update quantity'); }
                    });
                }

                function savePoints(value) {
                    send('{{ route('cart.points') }}', 'POST', { points: value }).then(function (res) {
                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                        if (res.ok) { reload(); } else { ctToast(res.j.message || 'Could not apply points'); }
                    });
                }

                function init() {
                    document.querySelectorAll('.ct-row').forEach(function (row) {
                        var input = row.querySelector('.js-qty');

                        row.querySelector('.js-minus').addEventListener('click', function () { setQty(row, (parseInt(input.value, 10) || 1) - 1); });
                        row.querySelector('.js-plus').addEventListener('click', function () { setQty(row, (parseInt(input.value, 10) || 1) + 1); });
                        input.addEventListener('change', function () { setQty(row, input.value); });

                        row.querySelector('.js-remove').addEventListener('click', function () {
                            if (row.dataset.busy) return;
                            row.dataset.busy = '1';
                            row.style.opacity = '.5';

                            send(BASE + '/' + row.dataset.key, 'DELETE').then(function (res) {
                                if (!res.ok) {
                                    row.style.opacity = '';
                                    delete row.dataset.busy;
                                    ctToast('Could not remove the item');
                                    return;
                                }
                                if (window.trk) {
                                    trk.removeFromCart([{
                                        id: row.dataset.pid, name: row.dataset.name,
                                        price: row.dataset.price, qty: row.dataset.qty,
                                        brand: row.dataset.brand || ''
                                    }]);
                                }
                                ctToast('Item removed from cart');
                                refresh();
                            });
                        });

                        var sel = row.querySelector('.js-install');
                        if (sel) {
                            sel.addEventListener('change', function () {
                                send(BASE + '/' + row.dataset.key + '/installation', 'PATCH', { installation_id: sel.value ? parseInt(sel.value, 10) : null }).then(reload);
                            });
                        }
                    });

                    document.querySelectorAll('.js-offer-add').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            send(BASE + '/add', 'POST', {
                                product_id: parseInt(btn.dataset.product, 10),
                                variation_id: parseInt(btn.dataset.variation, 10) || null,
                                quantity: 1
                            }).then(function (res) {
                                if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                                if (res.ok) {
                                    if (window.trk) {
                                        trk.addToCart([{ id: btn.dataset.product, name: btn.dataset.name || '', price: btn.dataset.price, qty: 1 }]);
                                    }
                                    setTimeout(reload, 300);
                                } else { ctToast(res.j.message || 'Could not add to cart'); }
                            });
                        });
                    });

                    document.querySelectorAll('.js-wish').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            send('{{ route('wishlist.toggle') }}', 'POST', { product_id: parseInt(btn.dataset.product, 10) }).then(function (res) {
                                if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                                if (!res.ok) { ctToast(res.j.message || 'Could not update wishlist'); return; }

                                btn.classList.toggle('on', !!res.j.wished);
                                ctToast(res.j.message);
                            });
                        });
                    });

                    /* ----- discount code ----- */
                    var codeBtn = document.getElementById('ct-code-btn');
                    if (codeBtn) {
                        codeBtn.addEventListener('click', function () {
                            if (codeBtn.textContent.trim() === 'Remove') {
                                send('{{ route('cart.coupon.remove') }}', 'DELETE').then(reload);
                                return;
                            }

                            var code = document.getElementById('ct-code').value.trim();

                            if (!code) { ctToast('Please enter a discount code'); return; }

                            send('{{ route('cart.coupon.apply') }}', 'POST', { code: code }).then(function (res) {
                                if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                                if (res.ok) { reload(); return; }

                                var msg = res.j.message;
                                if (!msg && res.j.errors) { msg = res.j.errors[Object.keys(res.j.errors)[0]][0]; }
                                ctToast(msg || 'Could not apply the code');
                            });
                        });
                    }

                    /* ----- reward points ----- */
                    var pApply = document.getElementById('ct-points-apply');
                    var pRemove = document.getElementById('ct-points-remove');

                    if (pApply) {
                        pApply.addEventListener('click', function () { savePoints(document.getElementById('ct-points').value.trim()); });
                    }
                    if (pRemove) {
                        pRemove.addEventListener('click', function (e) { e.preventDefault(); savePoints(0); });
                    }
                }

                init();
            })();
        </script>
@endsection
