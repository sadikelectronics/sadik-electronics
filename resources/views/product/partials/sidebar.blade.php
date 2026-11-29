@php $wishedIds = \App\Models\Wishlist::idsFor(); @endphp
<aside class="pf-side">
    <style>
        .pf-side { min-width: 0; }
        .pf-box { background: #fff; border-radius: 14px; padding: 18px; }
        .pf-box > h2 { margin: 2px 0 16px; font: 700 21px 'Plus Jakarta Sans', sans-serif; color: var(--text); }
        .pf-list { display: grid; gap: 14px; }

        .pf-card { position: relative; border: 1px solid var(--border); border-radius: 12px; padding: 14px; background: #fff; transition: box-shadow .15s, border-color .15s; }
        .pf-card:hover { border-color: color-mix(in srgb, var(--primary) 45%, var(--border)); box-shadow: 0 6px 18px rgba(15, 40, 36, .09); }
        .pf-top { display: flex; justify-content: space-between; align-items: flex-start; min-height: 30px; }
        .pf-off { background: var(--primary); color: #fff; border-radius: 99px; padding: 4px 11px; font: 700 13.5px Inter, sans-serif; }
        .pf-icons { display: flex; gap: 8px; margin-left: auto; position: relative; z-index: 3; }
        .pf-icons button { width: 34px; height: 34px; border-radius: 50%; border: 1px solid var(--border); background: #fff; color: #6B7280; display: grid; place-items: center; cursor: pointer; padding: 0; transition: .15s; }
        .pf-icons button:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .pf-icons button[disabled] { opacity: .45; cursor: not-allowed; }
        .pf-icons button.on, .pf-icons button.on:hover { background: #FFF3EE; border-color: var(--accent); color: var(--accent); }
        .pf-icons button.on svg { fill: currentColor; }
        .pf-icons svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }

        .pf-img { position: relative; display: block; height: 190px; margin: 2px 0 12px; overflow: hidden; }
        .pf-img img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; display: block; }
        .pf-img svg { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 48px; height: 48px; stroke: #C4C9CF; fill: none; stroke-width: 1.4; stroke-linecap: round; stroke-linejoin: round; }

        .pf-name { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font: 500 15.5px/1.5 Inter, sans-serif; color: var(--text); min-height: 46px; }
        .pf-name:hover { color: var(--primary); }
        .pf-price { margin-top: 6px; display: flex; flex-wrap: wrap; align-items: baseline; gap: 10px; }
        .pf-price b { font: 800 21px 'Plus Jakarta Sans', sans-serif; color: var(--primary); }
        .pf-price s { color: var(--muted); font-size: 14.5px; }
        .pf-stars { display: flex; align-items: center; gap: 2px; margin-top: 6px; color: var(--muted); font-size: 14px; }
        .pf-stars svg { width: 15px; height: 15px; fill: #D1D5DB; stroke: none; }
        .pf-stars svg.on { fill: #F59E0B; }
        .pf-stars span { margin-left: 6px; }
        .pf-link { position: absolute; inset: 0; border-radius: 12px; z-index: 1; }

        @media (max-width: 1100px) {
            .pf-list { grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); }
        }
    </style>

    <div class="pf-box">
        <h2>Frequently Bought Together</h2>

        <div class="pf-list">
            @foreach ($bundle as $item)
                <article class="pf-card">
                    <a class="pf-link" href="{{ $item['url'] }}" aria-label="{{ $item['name'] }}"></a>

                    <div class="pf-top">
                        @if ($item['discount'] > 0)
                            <span class="pf-off">-{{ $item['discount'] }}%</span>
                        @endif

                        <div class="pf-icons">
                            <button type="button" class="pf-add" aria-label="Add to cart"
                                    data-product="{{ $item['id'] }}" data-variation="{{ $item['variation_id'] }}"
                                    @disabled(! $item['in_stock'])>
                                <svg viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6"/></svg>
                            </button>
                            <button type="button" class="pf-wish {{ in_array($item['id'], $wishedIds) ? 'on' : '' }}" data-product="{{ $item['id'] }}" aria-label="Add to wishlist">
                                <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="pf-img">
                        @if ($item['image'])
                            <img src="{{ $item['image'] }}" alt="" loading="lazy">
                        @else
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/></svg>
                        @endif
                    </div>

                    <span class="pf-name">{{ $item['name'] }}</span>

                    <div class="pf-price">
                        <b>৳{{ number_format($item['price']) }}</b>
                        @if ($item['onSale'])<s>৳{{ number_format($item['regular']) }}</s>@endif
                    </div>

                    <div class="pf-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="{{ $i <= round($item['rating']) ? 'on' : '' }}" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        @endfor
                        <span>({{ $item['reviews'] }})</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <script>
        (function () {
            var CSRF = '{{ csrf_token() }}';

            function say(msg) {
                if (typeof window.pdToast === 'function') { window.pdToast(msg); } else { alert(msg); }
            }

            function post(url, body) {
                return fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify(body)
                }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, j: j }; }); });
            }

            document.addEventListener('click', function (e) {
                var wish = e.target.closest('.pf-wish');

                if (wish) {
                    e.preventDefault();

                    post('{{ route('wishlist.toggle') }}', { product_id: parseInt(wish.dataset.product, 10) }).then(function (res) {
                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                        if (!res.ok) { say(res.j.message || 'Could not update wishlist'); return; }

                        wish.classList.toggle('on', !!res.j.wished);
                        say(res.j.message);
                    }).catch(function () { say('Something went wrong. Try again.'); });

                    return;
                }

                var btn = e.target.closest('.pf-add');
                if (!btn || btn.disabled) { return; }

                e.preventDefault();

                post('{{ route('cart.add') }}', {
                    product_id: parseInt(btn.dataset.product, 10),
                    variation_id: parseInt(btn.dataset.variation, 10) || null,
                    quantity: 1
                }).then(function (res) {
                    if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                    if (!res.ok) { say(res.j.message || 'Could not add to cart'); return; }

                    document.querySelectorAll('[data-cart-count]').forEach(function (el) { el.textContent = res.j.count; });
                    say('Added to cart');
                }).catch(function () { say('Something went wrong. Try again.'); });
            });
        })();
    </script>
</aside>