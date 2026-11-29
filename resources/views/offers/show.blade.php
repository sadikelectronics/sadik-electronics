@extends('layouts.store')
@section('title', $offer->seo_title ?: $offer->name . ' — Sadik Electronics')
@section('meta_description', $offer->seo_description)

@section('content')
    @php
        $wishedIds = \App\Models\Wishlist::idsFor();

        // Pagination window: 1 2 3 … (current±1) … last-1 last
        $last = $products->lastPage();
        $cur = $products->currentPage();
        $pages = collect(range(1, $last))->filter(fn($n) => $n <= 3 || $n > $last - 2 || abs($n - $cur) <= 1)->values();
        $sorts = [
            'default' => 'Default',
            'price_asc' => 'Price: Low to High',
            'price_desc' => 'Price: High to Low',
            'newest' => 'Newest',
            'name' => 'Name: A to Z',
        ];
    @endphp

    <style>
        .od-wrap {
            max-width: none;
            margin: 0;
            padding: 20px 8px 48px;
        }

        .od-banner {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 16px;
            margin-bottom: 22px;
        }

        .od-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
        }

        .od-crumb {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            font: 500 16px Inter, sans-serif;
            color: var(--text);
        }

        .od-crumb a {
            color: var(--text);
            text-decoration: none;
        }

        .od-crumb a:hover {
            color: var(--primary);
        }

        .od-crumb span {
            color: var(--muted);
        }

        .od-title {
            margin: 10px 0 0;
            font: 700 26px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .od-desc {
            margin: 8px 0 0;
            color: #4B5563;
            max-width: 760px;
            line-height: 1.6;
        }

        .od-ended {
            margin-top: 10px;
            display: inline-block;
            background: #FEF3C7;
            color: #92400E;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 14px;
        }

        .od-timer {
            display: flex;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .1);
            padding: 12px 6px;
        }

        .od-timer div {
            min-width: 76px;
            text-align: center;
            padding: 0 12px;
            border-right: 1px solid var(--border);
        }

        .od-timer div:last-child {
            border-right: 0;
        }

        .od-timer b {
            display: block;
            font: 700 22px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            line-height: 1.2;
        }

        .od-timer small {
            font-size: 12px;
            color: var(--muted);
            letter-spacing: .5px;
        }

        .od-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 26px 0 18px;
        }

        .od-bar .found {
            font-size: 15px;
            color: var(--text);
        }

        .od-sort {
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 999px;
            padding: 9px 18px;
            font: 500 14px Inter, sans-serif;
            color: var(--text);
            cursor: pointer;
        }

        .od-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .pc {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
            padding: 16px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .pc-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 34px;
        }

        .pc-badge {
            background: var(--primary);
            color: #fff;
            border-radius: 999px;
            padding: 5px 12px;
            font: 700 14px Inter, sans-serif;
        }

        .pc-icons {
            display: flex;
            gap: 8px;
        }

        .pc-ic {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 0;
            background: #F1F5F4;
            color: #374151;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }

        .pc-ic:hover {
            background: var(--primary);
            color: #fff;
        }

        .pc-ic.on {
            color: #e11d48;
        }

        .pc-ic:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .pc-img {
            display: block;
            margin: 6px 0 12px;
            aspect-ratio: 1 / 1;
        }

        .pc-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .pc-name {
            color: var(--text);
            text-decoration: none;
            font: 400 16px/1.7 Inter, sans-serif;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 54px;
        }

        .pc-name:hover {
            color: var(--primary);
        }

        .pc-price {
            margin-top: 6px;
            display: flex;
            align-items: baseline;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pc-price b {
            font: 700 24px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .pc-price s {
            color: var(--muted);
            font-size: 16px;
        }

        .pc-rate {
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            font-size: 15px;
        }

        .stars {
            position: relative;
            display: inline-block;
            letter-spacing: 2px;
            color: #D1D5DB;
            font-size: 17px;
            line-height: 1;
        }

        .stars::before {
            content: '★★★★★';
            position: absolute;
            left: 0;
            top: 0;
            width: calc(var(--v) / 5 * 100%);
            overflow: hidden;
            white-space: nowrap;
            color: #F59E0B;
        }

        .pc-out {
            margin-left: auto;
            font-style: normal;
            font-size: 12px;
            color: #b91c1c;
            background: #FEE2E2;
            border-radius: 999px;
            padding: 2px 8px;
        }

        .od-pager {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .od-pager a,
        .od-pager span {
            min-width: 48px;
            height: 48px;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            background: #fff;
            color: var(--text);
            text-decoration: none;
            font: 500 14px Inter, sans-serif;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
        }

        .od-pager a:hover {
            background: #E5F2EF;
        }

        .od-pager .cur {
            background: var(--primary);
            color: #fff;
        }

        .od-pager .dis {
            opacity: .5;
            box-shadow: none;
        }

        .od-pager .dots {
            background: transparent;
            box-shadow: none;
            min-width: 30px;
            padding: 0;
        }

        .od-toast {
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
            z-index: 90;
        }

        .od-toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        @media (max-width: 1100px) {
            .od-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 780px) {
            .od-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .pc {
                padding: 12px;
            }

            .pc-price b {
                font-size: 19px;
            }

            .od-timer div {
                min-width: 56px;
                padding: 0 8px;
            }

            .od-title {
                font-size: 22px;
            }
        }
    </style>

    <div class="od-wrap">
        @if ($offer->banner?->url)
            <img class="od-banner" src="{{ $offer->banner->url }}" alt="{{ $offer->name }}">
        @endif

        <div class="od-head">
            <div>
                <div class="od-crumb">
                    <a href="{{ url('/') }}">Home</a><span>›</span>
                    <a href="{{ route('offers.index') }}">Latest Offers</a><span>›</span>
                    <span style="color:var(--text)">{{ $offer->name }}</span>
                </div>
                <h1 class="od-title">{{ $offer->name }}</h1>

                @if (filled($offer->description))
                    <p class="od-desc">{{ $offer->description }}</p>
                @endif

                @if ($ended)
                    <div class="od-ended">This offer has ended.</div>
                @endif
            </div>

            @if ($timerOn)
                <div class="od-timer" id="od-timer" data-end="{{ $offer->ends_at->toIso8601String() }}">
                    <div><b data-d>00</b><small>DAY</small></div>
                    <div><b data-h>00</b><small>HRS</small></div>
                    <div><b data-m>00</b><small>MIN</small></div>
                    <div><b data-s>00</b><small>SEC</small></div>
                </div>
            @endif
        </div>

        <div class="od-bar">
            <div class="found">{{ number_format($products->total()) }} items found</div>

            <form method="GET">
                <select name="sort" class="od-sort" onchange="this.form.submit()" aria-label="Sort by">
                    @foreach ($sorts as $key => $label)
                        <option value="{{ $key }}" @selected($sort === $key)>{{ $key === 'default' ? 'Sort By' : $label }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        @if ($products->count())
            <div class="od-grid">
                @foreach ($products as $p)
                    @include('partials.product-card', ['p' => $p, 'media' => $media, 'wishedIds' => $wishedIds])
                @endforeach
            </div>

            @if ($last > 1)
                <nav class="od-pager" aria-label="Pagination">
                    @if ($products->onFirstPage())
                        <span class="dis">PREV</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}">PREV</a>
                    @endif

                    @php $prev = 0; @endphp
                    @foreach ($pages as $n)
                        @if ($n - $prev > 1)
                            <span class="dots">…</span>
                        @endif

                        @if ($n === $cur)
                            <span class="cur">{{ $n }}</span>
                        @else
                            <a href="{{ $products->url($n) }}">{{ $n }}</a>
                        @endif
                        @php $prev = $n; @endphp
                    @endforeach

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}">NEXT</a>
                    @else
                        <span class="dis">NEXT</span>
                    @endif
                </nav>
            @endif
        @else
            <div style="padding:40px 0;color:var(--muted)">No products have been added to this offer yet.</div>
        @endif
    </div>

    <div class="od-toast" id="od-toast"></div>

    <script>
        (function () {
            var CSRF = '{{ csrf_token() }}';
            var toast = document.getElementById('od-toast'), tt;

            function say(msg) {
                toast.textContent = msg;
                toast.classList.add('show');
                clearTimeout(tt);
                tt = setTimeout(function () { toast.classList.remove('show'); }, 2000);
            }

            function send(url, body) {
                return fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify(body)
                }).then(function (r) {
                    return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, status: r.status, j: j }; });
                });
            }

            document.querySelectorAll('.js-add').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    send('{{ route('cart.add') }}', { product_id: parseInt(btn.dataset.product, 10), variation_id: null, quantity: 1 }).then(function (res) {
                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                        if (!res.ok) { say((res.j && res.j.message) || 'Could not add to cart'); return; }
                        document.querySelectorAll('[data-cart-count]').forEach(function (el) {
                            if (res.j && res.j.count !== undefined) { el.textContent = res.j.count; }
                        });
                        if (window.trk) {
                            trk.addToCart([{ id: btn.dataset.product, name: btn.dataset.name || '', price: btn.dataset.price, qty: 1 }]);
                        }
                        say('Added to cart');
                    });
                });
            });

            document.querySelectorAll('.js-wish').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    send('{{ route('wishlist.toggle') }}', { product_id: parseInt(btn.dataset.product, 10) }).then(function (res) {
                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                        if (!res.ok) { say((res.j && res.j.message) || 'Could not update wishlist'); return; }
                        var on = btn.classList.toggle('on');
                        btn.querySelector('svg').setAttribute('fill', on ? 'currentColor' : 'none');
                        say(on ? 'Added to wishlist' : 'Removed from wishlist');
                    });
                });
            });

            var t = document.getElementById('od-timer');

            if (t) {
                var end = new Date(t.dataset.end).getTime();
                var pad = function (n) { return String(n).padStart(2, '0'); };

                var tick = function () {
                    var left = Math.max(0, Math.floor((end - Date.now()) / 1000));
                    t.querySelector('[data-d]').textContent = pad(Math.floor(left / 86400));
                    t.querySelector('[data-h]').textContent = pad(Math.floor(left % 86400 / 3600));
                    t.querySelector('[data-m]').textContent = pad(Math.floor(left % 3600 / 60));
                    t.querySelector('[data-s]').textContent = pad(left % 60);
                };

                tick();
                setInterval(tick, 1000);
            }
        })();
    </script>
@endsection