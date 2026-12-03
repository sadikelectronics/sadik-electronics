@extends('account.layout')
@section('title', 'My Wishlist — Sadik Electronics')

@push('styles')
    <style>
        .wl-title {
            margin: 0 0 18px;
            font: 800 26px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .wl-head,
        .wl-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 150px 160px 90px;
            gap: 14px;
            align-items: center;
        }

        .wl-head {
            background: #EAF0EE;
            padding: 14px 16px;
            text-align: center;
            font: 500 16px Inter, sans-serif;
            color: #4B5563;
        }

        .wl-head span:first-child {
            text-align: left;
        }

        .wl-row {
            padding: 20px 16px;
            border-bottom: 1px solid var(--border);
        }

        .wl-prod {
            display: flex;
            gap: 16px;
            align-items: center;
            min-width: 0;
        }

        .wl-img {
            flex: 0 0 96px;
            height: 96px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .wl-img img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .wl-name {
            font: 500 17px/1.5 Inter, sans-serif;
            color: var(--text);
            display: block;
        }

        .wl-name:hover {
            color: var(--primary);
        }

        .wl-status {
            margin-top: 6px;
            font: 400 15.5px Inter, sans-serif;
            color: var(--text);
        }

        .wl-status b {
            font-weight: 500;
        }

        .wl-status .in {
            color: #15803D;
        }

        .wl-status .out {
            color: #DC2626;
        }

        .wl-price {
            text-align: center;
        }

        .wl-price b {
            display: block;
            font: 800 20px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .wl-price s {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 14.5px;
        }

        .wl-act {
            text-align: center;
        }

        .wl-buy {
            border: 0;
            border-radius: 99px;
            background: var(--primary);
            color: #fff;
            padding: 12px 30px;
            font: 600 18px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
        }

        .wl-buy:hover {
            background: var(--secondary);
        }

        .wl-buy[disabled] {
            background: #D1D5DB;
            color: #6B7280;
            cursor: not-allowed;
            padding: 12px 22px;
            font-size: 16px;
        }

        .wl-rm {
            text-align: center;
        }

        .wl-rm button {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 0;
            background: transparent;
            color: #DC2626;
            cursor: pointer;
            display: inline-grid;
            place-items: center;
            padding: 0;
        }

        .wl-rm button:hover {
            background: #FDE8E8;
        }

        .wl-rm svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .wl-empty {
            text-align: center;
            padding: 60px 10px;
        }

        .wl-empty svg {
            width: 80px;
            height: 80px;
            stroke: #C4C9CF;
            fill: none;
            stroke-width: 1.4;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .wl-empty h3 {
            margin: 14px 0 6px;
            font: 700 22px 'Plus Jakarta Sans', sans-serif;
        }

        .wl-empty p {
            margin: 0 0 18px;
            color: var(--muted);
        }

        .wl-empty a {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            border-radius: 6px;
            padding: 12px 28px;
            font: 600 16px Inter, sans-serif;
        }

        .wl-toast {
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
            max-width: 90vw;
            text-align: center;
        }

        .wl-toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        /* ---------- Tablet ---------- */
        @media (max-width: 900px) {

            .wl-head,
            .wl-row {
                grid-template-columns: minmax(0, 1fr) 120px 140px 60px;
                gap: 10px;
            }

            .wl-buy {
                padding: 10px 22px;
                font-size: 16px;
            }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .wl-title {
                font-size: 19px;
                margin: 0 0 4px;
                padding-bottom: 10px;
            }

            .wl-head {
                display: none;
            }

            /* row 1: image + name/status, delete icon in the corner
                   row 2: price on the left, Buy Now on the right */
            .wl-row {
                position: relative;
                grid-template-columns: minmax(0, 1fr) auto;
                gap: 10px 12px;
                align-items: center;
                padding: 14px 0;
            }

            .wl-prod {
                grid-column: 1 / -1;
                gap: 12px;
                align-items: flex-start;
                padding-right: 34px;
            }

            .wl-img {
                flex: 0 0 80px;
                height: 80px;
                border-radius: 6px;
            }

            .wl-name {
                font-size: 14px;
                line-height: 1.4;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .wl-status {
                margin-top: 4px;
                font-size: 13px;
            }

            .wl-price {
                grid-column: 1;
                text-align: left;
                display: flex;
                align-items: baseline;
                flex-wrap: wrap;
                gap: 2px 8px;
            }

            .wl-price b {
                display: inline;
                font-size: 17px;
            }

            .wl-price s {
                display: inline;
                margin: 0;
                font-size: 13px;
            }

            .wl-act {
                grid-column: 2;
                text-align: right;
            }

            .wl-buy {
                padding: 9px 22px;
                font-size: 14px;
            }

            .wl-buy[disabled] {
                padding: 9px 16px;
                font-size: 13px;
            }

            .wl-rm {
                position: absolute;
                top: 10px;
                right: 0;
                grid-column: auto;
                grid-row: auto;
                text-align: right;
            }

            .wl-rm button {
                width: 32px;
                height: 32px;
                background: #FDE8E8;
            }

            .wl-rm svg {
                width: 16px;
                height: 16px;
            }

            .wl-empty {
                padding: 36px 10px;
            }

            .wl-empty svg {
                width: 64px;
                height: 64px;
            }

            .wl-empty h3 {
                font-size: 18px;
            }

            .wl-empty p {
                font-size: 14px;
            }

            .wl-empty a {
                padding: 11px 24px;
                font-size: 15px;
            }

            .wl-toast {
                bottom: 90px;
            }
        }
    </style>
@endpush

@section('account')
    @php $money = fn($n) => '৳' . number_format($n); @endphp

    <h2 class="wl-title">My Wishlist ({{ count($items) }})</h2>

    @if (count($items))
        <div class="wl-head">
            <span>Products details</span>
            <span>Price</span>
            <span>Action</span>
            <span>Remove</span>
        </div>

        @foreach ($items as $item)
            <div class="wl-row" data-product="{{ $item['id'] }}">
                <div class="wl-prod">
                    <a class="wl-img" href="{{ $item['url'] }}">
                        @if ($item['image'])<img src="{{ $item['image'] }}" alt="" loading="lazy">@endif
                    </a>
                    <div>
                        <a class="wl-name notranslate" translate="no" href="{{ $item['url'] }}">{{ $item['name'] }}</a>
                        <div class="wl-status">
                            Status:
                            @if ($item['in_stock'])
                                <b class="in">in-stock</b>
                            @else
                                <b class="out">out-of-stock</b>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="wl-price">
                    <b>{{ $money($item['price']) }}</b>
                    @if ($item['onSale'])<s>{{ $money($item['regular']) }}</s>@endif
                </div>

                <div class="wl-act">
                    @if ($item['in_stock'])
                        <button type="button" class="wl-buy js-buy">Buy Now</button>
                    @else
                        <button type="button" class="wl-buy" disabled>Out of stock</button>
                    @endif
                </div>

                <div class="wl-rm">
                    <button type="button" class="js-rm" aria-label="Remove from wishlist">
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
        <div class="wl-empty">
            <svg viewBox="0 0 24 24">
                <path
                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
            </svg>
            <h3>Your wishlist is empty</h3>
            <p>Tap the heart on any product to save it here.</p>
            <a href="{{ url('/') }}">Continue shopping</a>
        </div>
    @endif

    <div class="wl-toast" id="wl-toast"></div>

    <script>
        (function () {
            var CSRF = '{{ csrf_token() }}';
            var toast = document.getElementById('wl-toast'), timer;

            function say(msg) {
                toast.textContent = msg;
                toast.classList.add('show');
                clearTimeout(timer);
                timer = setTimeout(function () { toast.classList.remove('show'); }, 2200);
            }

            function send(url, body) {
                return fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify(body)
                }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; }); });
            }

            document.querySelectorAll('.wl-row').forEach(function (row) {
                var id = parseInt(row.dataset.product, 10);

                row.querySelector('.js-rm').addEventListener('click', function () {
                    send('{{ route('wishlist.toggle') }}', { product_id: id }).then(function (res) {
                        if (res.ok) { window.location.reload(); } else { say(res.j.message || 'Could not remove'); }
                    });
                });

                var buy = row.querySelector('.js-buy');
                if (buy) {
                    buy.addEventListener('click', function () {
                        send('{{ route('cart.add') }}', { product_id: id, quantity: 1 }).then(function (res) {
                            if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                            if (res.ok) { window.location.href = '{{ route('cart.index') }}'; } else { say(res.j.message || 'Could not add to cart'); }
                        });
                    });
                }
            });
        })();
    </script>
@endsection
