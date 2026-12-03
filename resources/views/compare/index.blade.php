@extends('layouts.store')

@section('title', 'Compare Products - ' . \App\Models\SiteSetting::current()->site_name)

@push('styles')
    <style>
        .cp-wrap { padding: 22px 0 40px; }
        .cp-title { margin: 0 0 16px; font: 700 28px 'Plus Jakarta Sans', sans-serif; color: var(--primary); }
        .cp-tools { display: flex; justify-content: flex-end; margin-bottom: 10px; }
        .cp-diff { display: inline-flex; align-items: center; gap: 8px; font: 600 14px Inter, sans-serif; color: var(--text); cursor: pointer; }
        .cp-card { background: #fff; border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
 .cp-note { margin: 0 0 12px; padding: 10px 14px; border: 1px solid #F5D9A8; background: #FFF8EB; color: #7A4B00; border-radius: 8px; font: 500 14px/1.5 Inter, sans-serif; }

        .cp-head, .cp-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .cp-row[hidden], .cp-group[hidden] { display: none; }

        /* header: intro + two product columns */
        .cp-intro { padding: 24px 22px; background: #F7FAF9; }
        .cp-intro h2 { margin: 0 0 10px; font: 500 24px 'Plus Jakarta Sans', sans-serif; color: var(--text); }
        .cp-intro p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.6; }
        .cp-pcell { padding: 16px 20px 20px; border-left: 1px solid var(--border); text-align: center; min-width: 0; }

        .cp-search { position: relative; margin-bottom: 14px; }
        .cp-search input { width: 100%; height: 40px; border: 0; border-radius: 99px; background: #E6F0EE; padding: 0 16px 0 38px; font: 400 14px Inter, sans-serif; color: var(--text); outline: none; }
        .cp-search input:focus { box-shadow: 0 0 0 2px var(--primary); }
        .cp-search svg { position: absolute; left: 13px; top: 11px; width: 18px; height: 18px; stroke: var(--muted); fill: none; stroke-width: 2; stroke-linecap: round; }
        .cp-results { position: absolute; z-index: 20; left: 0; right: 0; top: 46px; background: #fff; border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 10px 24px rgba(0, 0, 0, .12); text-align: left; max-height: 340px; overflow: auto; }
        .cp-results[hidden] { display: none; }
        .cp-res { display: grid; grid-template-columns: 44px minmax(0, 1fr); gap: 10px; align-items: center; width: 100%; padding: 8px 10px; border: 0; background: #fff; cursor: pointer; text-align: left; font: 500 13.5px/1.4 Inter, sans-serif; color: var(--text); }
        .cp-res:hover { background: #F1F7F5; }
        .cp-res img { width: 44px; height: 44px; object-fit: contain; }
        .cp-res small { display: block; color: var(--primary); font-weight: 700; }
        .cp-none { padding: 12px; color: var(--muted); font-size: 13.5px; }

        .cp-img { display: block; width: 160px; height: 160px; margin: 0 auto 12px; border: 1px solid var(--border); border-radius: 8px; padding: 6px; background: #fff; }
        .cp-img img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .cp-name { display: block; font: 500 18px/1.4 'Plus Jakarta Sans', sans-serif; color: var(--text); text-decoration: none; margin-bottom: 8px; }
        .cp-price b { font: 700 20px 'Plus Jakarta Sans', sans-serif; color: var(--text); }
        .cp-price s { margin-left: 6px; color: var(--muted); font-size: 13px; }
        .cp-btns { display: flex; gap: 10px; margin-top: 14px; }
        .cp-shop, .cp-remove { flex: 1; height: 42px; border-radius: 99px; border: 0; font: 600 15px Inter, sans-serif; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; }
        .cp-shop { background: var(--primary); color: #fff; }
        .cp-remove { background: #FBE9E9; color: #B42318; }
        .cp-empty { min-height: 210px; display: grid; place-items: center; color: var(--muted); font-size: 14.5px; padding: 10px; }

        /* specification rows */
        .cp-grp { padding: 12px 22px; background: #F1F7F5; color: var(--primary); font: 700 15px 'Plus Jakarta Sans', sans-serif; border-top: 1px solid var(--border); }
        .cp-row { border-top: 1px solid var(--border); }
        .cp-label, .cp-val { padding: 10px 12px; font: 500 14px/1.5 Inter, sans-serif; color: var(--text); overflow-wrap: anywhere; min-width: 0; }
        .cp-label { font-weight: 600; padding-left: 22px; }
        .cp-val { border-left: 1px solid var(--border); }
        .cp-val.dash { color: var(--muted); }

        @media (max-width: 640px) {
            .cp-title { font-size: 22px; }
            .cp-head, .cp-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cp-intro { display: none; }
            .cp-head > .cp-pcell:nth-child(2) { border-left: 0; }
            .cp-pcell { padding: 12px 10px 14px; }
            .cp-img { width: 110px; height: 110px; }
            .cp-name { font-size: 14px; }
            .cp-price b { font-size: 16px; }
            .cp-btns { flex-direction: column; gap: 8px; }
            .cp-shop, .cp-remove { height: 38px; font-size: 14px; }
            .cp-empty { min-height: 140px; font-size: 13px; }
            .cp-grp { padding: 10px 12px; font-size: 14px; }
            .cp-label { grid-column: 1 / -1; background: #F7FAF9; padding: 6px 10px; font-size: 12px; color: var(--muted); }
            .cp-val { padding: 8px 10px; font-size: 13px; }
            .cp-label + .cp-val { border-left: 0; }
        }
    </style>
@endpush

@section('content')
    <div class="cp-wrap">
        <h1 class="cp-title">Compare Selected Product</h1>

        @if ($cards->count() === 2)
            <div class="cp-tools">
                <label class="cp-diff"><input type="checkbox" id="cp-diff"> Show only differences</label>
            </div>
        @endif

         @if ($mixed)
            <p class="cp-note">These two products are different types, so many rows will be empty ("-") for one of them.</p>
        @endif

        <div class="cp-card">
            <div class="cp-head">
                <div class="cp-intro">
                    <h2>Compare Products</h2>
                    <p>Find and select products to see the differences and similarities between them</p>
                </div>

                @for ($i = 0; $i < 2; $i++)
                    @php $c = $cards[$i] ?? null; @endphp
                    <div class="cp-pcell">
                        <div class="cp-search" data-slot="{{ $i }}">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.3-4.3" /></svg>
                            <input type="text" placeholder="Search..." autocomplete="off" aria-label="Search products">
                            <div class="cp-results" hidden></div>
                        </div>

                        @if ($c)
                            <a class="cp-img" href="{{ $c['url'] }}">
                                @if ($c['image'])
                                    <img src="{{ $c['image'] }}" alt="{{ $c['name'] }}">
                                @endif
                            </a>
                            <a class="cp-name notranslate" translate="no" href="{{ $c['url'] }}">{{ $c['name'] }}</a>
                            <div class="cp-price">
                                <b>৳ {{ number_format($c['price']) }}</b>
                                @if ($c['onSale'])
                                    <s>৳ {{ number_format($c['regular']) }}</s>
                                @endif
                            </div>
                            <div class="cp-btns">
                                <a class="cp-shop" href="{{ $c['url'] }}">Shop Now</a>
                                <button type="button" class="cp-remove" data-slot="{{ $i }}">Remove</button>
                            </div>
                        @else
                            <div class="cp-empty">Search above and pick a product to compare.</div>
                        @endif
                    </div>
                @endfor
            </div>

            @foreach ($rows as $group)
                <div class="cp-group">
                    <div class="cp-grp">{{ $group['name'] }}</div>
                    @foreach ($group['rows'] as $row)
                        <div class="cp-row {{ $row['same'] ? 'is-same' : '' }}">
                            <div class="cp-label">{{ $row['label'] }}</div>
                            @for ($i = 0; $i < 2; $i++)
                                @php $v = $row['values'][$i] ?? null; @endphp
                                <div class="cp-val {{ $v === null ? 'dash' : '' }}">{!! $v === null ? '-' : nl2br(e($v)) !!}</div>
                            @endfor
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <script>
        (function () {
            var IDS = @json($cards->pluck('id')->values());
            var BASE = @json(route('compare.index'));
            var SEARCH = @json(route('compare.search'));

            // Keep the browser's saved selection the same as this page.
            if (window.sxCompare) { sxCompare.set(IDS); }

            function go(ids) {
                ids = ids.filter(Boolean);
                window.location.href = ids.length ? BASE + '?ids=' + ids.join(',') : BASE;
            }

            document.querySelectorAll('.cp-remove').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var ids = IDS.slice();
                    ids.splice(parseInt(btn.dataset.slot, 10), 1);
                    go(ids);
                });
            });

            document.querySelectorAll('.cp-search').forEach(function (box) {
                var slot = parseInt(box.dataset.slot, 10);
                var input = box.querySelector('input');
                var list = box.querySelector('.cp-results');
                var timer = null;

                function money(n) { return '৳ ' + Math.round(n).toLocaleString('en-US'); }

                function show(results) {
                    list.innerHTML = '';

                    if (!results.length) {
                        var none = document.createElement('div');
                        none.className = 'cp-none';
                        none.textContent = 'No product found';
                        list.appendChild(none);
                    }

                    results.forEach(function (r) {
                        var b = document.createElement('button');
                        b.type = 'button';
                        b.className = 'cp-res';

                        var img = document.createElement('img');
                        img.alt = '';
                        if (r.image) { img.src = r.image; }

                        var txt = document.createElement('span');
                        txt.textContent = r.name;
                        var price = document.createElement('small');
                        price.textContent = money(r.price);
                        txt.appendChild(price);

                        b.appendChild(img);
                        b.appendChild(txt);
                        b.addEventListener('click', function () {
                            var ids = IDS.slice();
                            ids[slot] = r.id;
                            go(ids);
                        });
                        list.appendChild(b);
                    });

                    list.hidden = false;
                }

                input.addEventListener('input', function () {
                    clearTimeout(timer);
                    var q = input.value.trim();

                    if (q.length < 2) { list.hidden = true; return; }

                    timer = setTimeout(function () {
                        var other = IDS[slot === 0 ? 1 : 0] || 0;
                        fetch(SEARCH + '?q=' + encodeURIComponent(q) + '&exclude=' + other, { headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json(); })
                            .then(function (j) { show(j.results || []); })
                            .catch(function () { list.hidden = true; });
                    }, 250);
                });

                document.addEventListener('click', function (e) {
                    if (!box.contains(e.target)) { list.hidden = true; }
                });
            });

            // "Show only differences"
            var toggle = document.getElementById('cp-diff');
            if (toggle) {
                toggle.addEventListener('change', function () {
                    document.querySelectorAll('.cp-group').forEach(function (g) {
                        var visible = 0;
                        g.querySelectorAll('.cp-row').forEach(function (r) {
                            var hide = toggle.checked && r.classList.contains('is-same');
                            r.hidden = hide;
                            if (!hide) { visible++; }
                        });
                        g.hidden = visible === 0;
                    });
                });
            }
        })();
    </script>
@endsection
