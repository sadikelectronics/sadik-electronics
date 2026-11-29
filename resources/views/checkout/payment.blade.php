@extends('layouts.store')

@section('title', 'Payment — ' . \App\Models\SiteSetting::current()->site_name)

@push('styles')
    <style>
        .co-wrap { padding: 22px 0 40px; }
        .co-grid { display: grid; grid-template-columns: minmax(0, 1fr) 480px; background: #fff; border-radius: 14px; overflow: hidden; }
        .co-main { padding: 22px 26px 30px; min-width: 0; }
        .co-title { margin: 0 0 22px; padding-bottom: 16px; border-bottom: 1px solid var(--border); font: 800 28px 'Plus Jakarta Sans', sans-serif; color: var(--primary); }

        .pm { display: flex; align-items: center; gap: 18px; background: #F5F5F5; border: 1px solid var(--border); border-radius: 10px; padding: 20px; margin-bottom: 18px; cursor: pointer; }
        .pm input { position: absolute; opacity: 0; pointer-events: none; }
        .pm .ico { flex: 0 0 60px; height: 60px; background: #fff; display: grid; place-items: center; }
        .pm .ico svg { width: 40px; height: 40px; stroke: var(--primary); fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
        .pm .nm { flex: 1; min-width: 0; font: 700 20px 'Plus Jakarta Sans', sans-serif; color: #111; }
        .pm .radio { flex: 0 0 38px; height: 38px; border-radius: 50%; background: #fff; box-shadow: 0 1px 4px rgba(0, 0, 0, .18); display: grid; place-items: center; }
        .pm .radio::after { content: ''; width: 24px; height: 24px; border-radius: 50%; background: #8A8D8C; }
        .pm input:checked ~ .radio::after { background: var(--primary); }
        .pm:has(input:checked) { border-color: var(--primary); }

        .co-side { background: #F3F4F6; padding: 26px 26px 28px; min-width: 0; }
        .co-side h2 { margin: 0 0 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border); font: 800 28px 'Plus Jakarta Sans', sans-serif; color: var(--primary); }
        .co-side h3 { margin: 18px 0 12px; font: 600 20px 'Plus Jakarta Sans', sans-serif; color: var(--text); }
        .co-side p.hint { margin: 0 0 12px; font-size: 16px; color: var(--text); }
        .co-apply { display: flex; gap: 12px; }
        .co-apply input { flex: 1; min-width: 0; border: 1px solid var(--border); border-radius: 6px; padding: 0 16px; height: 56px; font: 400 16px Inter, sans-serif; background: #fff; }
        .co-apply input:focus { outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent); border-color: var(--primary); }
        .co-apply button { flex: 0 0 auto; min-width: 120px; height: 56px; border: 0; border-radius: 6px; background: var(--primary); color: #fff; font: 600 16px Inter, sans-serif; cursor: pointer; }
        .co-apply button:hover { background: var(--secondary); }

        .co-items { margin-top: 22px; background: #D9DBDD; border-radius: 4px; }
        .co-items > button { width: 100%; display: flex; justify-content: space-between; align-items: center; border: 0; background: transparent; padding: 16px 14px; font: 500 18px Inter, sans-serif; color: var(--text); cursor: pointer; }
        .co-items > button svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; transition: transform .15s; vertical-align: -2px; }
        .co-items.open > button svg { transform: rotate(90deg); }
        .co-ilist { display: none; padding: 4px 14px 14px; }
        .co-items.open .co-ilist { display: block; }
        .co-it { display: flex; gap: 12px; align-items: center; padding: 10px 0; border-top: 1px solid #C5C8CA; }
        .co-it img { width: 52px; height: 52px; object-fit: contain; background: #fff; border-radius: 6px; flex: 0 0 52px; }
        .co-it div { flex: 1; min-width: 0; font: 500 14.5px/1.4 Inter, sans-serif; color: var(--text); }
        .co-it small { display: block; color: var(--muted); font-size: 13px; }
        .co-it b { font: 700 15px 'Plus Jakarta Sans', sans-serif; color: var(--primary); white-space: nowrap; }

        .co-sums { margin-top: 18px; }
        .co-sums div { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; padding: 9px 0; font: 500 19px 'Plus Jakarta Sans', sans-serif; color: var(--text); }
        .co-sums div b { font-weight: 500; }
        .co-sums .green b { color: var(--primary); }
        .co-sums .total { margin-top: 8px; padding-top: 16px; border-top: 1px solid var(--border); font-weight: 700; }
        .co-sums .total b { font-weight: 700; color: var(--primary); }

        .co-terms { display: flex; gap: 10px; align-items: flex-start; margin-top: 18px; font: 400 14.5px/1.6 Inter, sans-serif; color: #4B5563; }
        .co-terms input { width: 18px; height: 18px; margin-top: 3px; accent-color: var(--primary); flex: 0 0 auto; }
        .co-terms a { color: var(--primary); text-decoration: underline; }
        .co-pay { margin-top: 20px; display: block; width: 100%; height: 72px; border: 0; border-radius: 6px; background: var(--primary); color: #fff; font: 700 28px 'Plus Jakarta Sans', sans-serif; cursor: pointer; }
        .co-pay:hover { background: var(--secondary); }
        .co-pay[disabled] { opacity: .6; cursor: not-allowed; }
        .co-agree { margin: 18px 0 0; text-align: center; font: 400 14px/1.5 Inter, sans-serif; color: var(--text); }

        .co-toast { position: fixed; left: 50%; bottom: 28px; transform: translate(-50%, 20px); background: #111827; color: #fff; padding: 11px 20px; border-radius: 8px; font: 500 14.5px Inter, sans-serif; opacity: 0; pointer-events: none; transition: .2s; z-index: 80; max-width: 90vw; text-align: center; }
        .co-toast.show { opacity: 1; transform: translate(-50%, 0); }

        @media (max-width: 1100px) { .co-grid { grid-template-columns: 1fr; } }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .co-wrap { padding: 12px 0 24px; }

            .co-main { padding: 16px 14px 20px; }
            .co-title { margin: 0 0 14px; padding-bottom: 12px; font-size: 20px; }

            /* payment method cards */
            .pm { gap: 12px; padding: 10px 12px; margin-bottom: 10px; border-radius: 8px; }
            .pm .ico { flex: 0 0 44px; height: 44px; border-radius: 6px; }
            .pm .ico svg { width: 26px; height: 26px; }
            .pm .nm { font-size: 15px; }
            .pm .radio { flex: 0 0 28px; height: 28px; }
            .pm .radio::after { width: 17px; height: 17px; }

            /* order summary */
            .co-side { padding: 18px 14px 22px; }
            .co-side h2 { margin: 0 0 12px; padding-bottom: 12px; font-size: 20px; }
            .co-side h3 { margin: 14px 0 8px; font-size: 16px; }
            .co-side p.hint { margin: 0 0 8px; font-size: 14px; }
            .co-apply { gap: 8px; }
            .co-apply input { height: 46px; padding: 0 12px; font-size: 14.5px; }
            .co-apply button { min-width: 88px; height: 46px; font-size: 15px; }

            .co-items { margin-top: 16px; }
            .co-items > button { padding: 12px; font-size: 14px; }
            .co-items > button svg { width: 14px; height: 14px; }
            .co-ilist { padding: 2px 12px 12px; }
            .co-it { gap: 10px; }
            .co-it img { width: 44px; height: 44px; flex-basis: 44px; }
            .co-it div { font-size: 13px; }
            .co-it small { font-size: 12px; }
            .co-it b { font-size: 13.5px; }

            .co-sums { margin-top: 14px; }
            .co-sums div { padding: 6px 0; font-size: 15px; }
            .co-sums .total { margin-top: 6px; padding-top: 12px; }

            .co-terms { margin-top: 14px; font-size: 12.5px; line-height: 1.55; }
            .co-terms input { width: 16px; height: 16px; }
            .co-pay { margin-top: 16px; height: 52px; font-size: 18px; }
            .co-agree { display: none; }

            .co-toast { bottom: 90px; }
        }
    </style>
@endpush

@section('content')
    @php
        $money = fn ($n) => '৳' . number_format($n);
        $grand = $totals['total'] + $option['charge'];
    @endphp

    <div class="co-wrap">
        <div class="co-grid">

            <div class="co-main">
                <h1 class="co-title">Select Payment Method</h1>

                <label class="pm">
                    <input type="radio" name="payment" value="cod" checked>
                    <span class="ico">
                        <svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v.01M18 14.5v.01"/></svg>
                    </span>
                    <span class="nm">Cash on Delivery</span>
                    <span class="radio"></span>
                </label>

                <label class="pm">
                    <input type="radio" name="payment" value="card_on_delivery">
                    <span class="ico">
                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/><path d="M6 15h4"/></svg>
                    </span>
                    <span class="nm">Card on Delivery</span>
                    <span class="radio"></span>
                </label>
            </div>

            <aside class="co-side">
                <h2>Order Summary</h2>

                @php $coupon = app(\App\Services\CouponService::class)->applied($lines); @endphp
                <h3>Apply discount code</h3>
                <div class="co-apply">
                    <input type="text" id="co-coupon" placeholder="Enter discount code" value="{{ $coupon['code'] ?? '' }}" @readonly($coupon)>
                    <button type="button" id="co-coupon-btn">{{ $coupon ? 'Remove' : 'Apply' }}</button>
                </div>
                @if ($coupon)
                    <p class="hint" style="margin:10px 0 0;color:var(--primary)">
                        {{ $coupon['code'] }} applied (−{{ $money($coupon['amount']) }}).
                    </p>
                @endif
                <h3>Use reward points</h3>
                <p class="hint">You have {{ number_format((int) $customer->points) }} club points available.</p>
                <div class="co-apply">
                    <input type="text" inputmode="numeric" placeholder="Enter reward amount" id="co-points" value="{{ $totals['points_used'] ?: '' }}">
                    <button type="button" id="co-points-apply">{{ $totals['points_used'] ? 'Update' : 'Apply' }}</button>
                </div>
                @if ($totals['points_used'])
                    <p class="hint" style="margin:10px 0 0;color:var(--primary)">
                        {{ number_format($totals['points_used']) }} points applied (−{{ $money($totals['points']) }}).
                        <a href="#" id="co-points-remove" style="text-decoration:underline">Remove</a>
                    </p>
                @endif

                <div class="co-items" id="co-items">
                    <button type="button">
                        <span>{{ $totals['items'] }} {{ $totals['items'] === 1 ? 'item' : 'items' }} to checkout</span>
                        <span>Details <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></span>
                    </button>
                    <div class="co-ilist">
                        @foreach ($lines as $line)
                            <div class="co-it">
                                @if ($line['image'])<img src="{{ $line['image'] }}" alt="">@endif
                                <div>
                                    {{ $line['name'] }}
                                    <small>
                                        Qty {{ $line['quantity'] }} × {{ $money($line['price']) }}
                                        @if ($line['install_total'] > 0) · Installation {{ $money($line['install_total']) }} @endif
                                    </small>
                                </div>
                                <b>{{ $money($line['subtotal']) }}</b>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="co-sums">
                    <div class="green"><span>Subtotal ({{ $totals['items'] }}):</span> <b>{{ $money($totals['subtotal']) }}</b></div>
                    <div><span>Discount:</span> <b>{{ $money($totals['discount']) }}</b></div>
                    <div><span>Points Discount:</span> <b>{{ $money($totals['points']) }}</b></div>
                    @if ($totals['installation'] > 0)
                        <div><span>Installation:</span> <b>{{ $money($totals['installation']) }}</b></div>
                    @endif
                    <div><span>Shipping:</span> <b>{{ $money($option['charge']) }}</b></div>
                    <div class="total"><span>Total:</span> <b>{{ $money($grand) }}</b></div>
                </div>

                <label class="co-terms">
                    <input type="checkbox" id="co-agree" checked>
                    <span>
                        I have read and agree to the
                        <a href="{{ url('/terms-and-conditions') }}" target="_blank">Terms and Conditions</a>,
                        <a href="{{ url('/privacy-policy') }}" target="_blank">Privacy Policy</a> and
                        <a href="{{ url('/refund-and-return-policy') }}" target="_blank">Refund and Return Policy</a>
                    </span>
                </label>

                <button type="button" class="co-pay" id="co-pay">Place Order</button>

                <p class="co-agree">I have read and agree to the Terms and Conditions, Privacy Policy and Refund and Return Policy</p>
            </aside>
        </div>
    </div>

    <div class="co-toast" id="co-toast"></div>

    @php
        $trkItems = collect($lines)->map(fn ($l) => [
            'id' => $l['product_id'],
            'name' => $l['name'],
            'price' => $l['price'],
            'qty' => $l['quantity'],
            'brand' => collect([$l['brand'] ?? '', filled($l['sold_by'] ?? '') ? 'Sold by: ' . $l['sold_by'] : ''])->filter()->implode(' | '),
        ])->values();
    @endphp
    <script>
        if (window.trk) { trk.addPaymentInfo(@json($trkItems)); }
    </script>

    <script>
        (function () {
            var CSRF = '{{ csrf_token() }}';
            var DELIVERY_ID = {{ (int) $option['id'] }};
            var INSTRUCTION = @json($instruction);

            var $ = function (id) { return document.getElementById(id); };
            var toast = $('co-toast'), timer;

            window.coToast = function (msg) {
                toast.textContent = msg;
                toast.classList.add('show');
                clearTimeout(timer);
                timer = setTimeout(function () { toast.classList.remove('show'); }, 2800);
            };

            function send(url, method, body) {
                return fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: body ? JSON.stringify(body) : undefined
                }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); });
            }

            function firstError(res, fallback) {
                if (res.j && res.j.errors) {
                    var k = Object.keys(res.j.errors)[0];
                    return res.j.errors[k][0];
                }
                return (res.j && res.j.message) || fallback;
            }

            $('co-items').querySelector('button').addEventListener('click', function () {
                $('co-items').classList.toggle('open');
            });

            /* reward points */
            function savePoints(value) {
                send('{{ route('cart.points') }}', 'POST', { points: value }).then(function (res) {
                    if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                    if (res.ok) { window.location.reload(); } else { coToast(res.j.message || 'Could not apply points'); }
                });
            }
            $('co-points-apply').addEventListener('click', function () { savePoints($('co-points').value.trim()); });
            if ($('co-points-remove')) {
                $('co-points-remove').addEventListener('click', function (e) { e.preventDefault(); savePoints(0); });
            }

            /* place order */
            $('co-pay').addEventListener('click', function () {
                var btn = $('co-pay');
                var m = document.querySelector('input[name="payment"]:checked');

                if (!m) { coToast('Please select a payment method'); return; }
                if (!$('co-agree').checked) { coToast('Please agree to the terms to continue'); return; }

                btn.disabled = true;
                btn.textContent = 'Placing order...';

                send('{{ route('checkout.place') }}', 'POST', {
                    delivery_type_id: DELIVERY_ID,
                    instruction: INSTRUCTION,
                    payment_method: m.value,
                    agree: true
                }).then(function (res) {
                    if (res.ok && res.j.redirect) { window.location.href = res.j.redirect; return; }

                    btn.disabled = false;
                    btn.textContent = 'Place Order';

                    if (res.status === 401) { window.location.href = '{{ route('login') }}'; return; }

                    coToast(firstError(res, 'Could not place the order'));
                }).catch(function () {
                    btn.disabled = false;
                    btn.textContent = 'Place Order';
                    coToast('Something went wrong. Try again.');
                });
            });
        })();
    </script>
@endsection
