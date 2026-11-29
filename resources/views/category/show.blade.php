@extends('layouts.store')
@section('title', $category->seo_title ?: $category->name . ' — Sadik Electronics')
@section('meta_description', $category->seo_description)

@section('content')
    @php
        $wishedIds = \App\Models\Wishlist::idsFor();

        $last = $products->lastPage();
        $cur = $products->currentPage();
        $pages = collect(range(1, $last))->filter(fn($n) => $n <= 3 || $n > $last - 2 || abs($n - $cur) <= 1)->values();

        $range = max(1, $maxBound - $minBound);
        $step = $range > 5000 ? 100 : 1;
    @endphp

    @include('partials.listing-styles')
    @include('partials.filter-styles')


    <div class="cp-wrap">
        @if ($category->banner?->url)
            <img class="cp-banner" src="{{ $category->banner->url }}" alt="{{ $category->name }}">
        @endif

        <div class="cp-crumb">
            <a href="{{ url('/') }}" style="display:inline-flex;align-items:center;gap:6px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z" />
                </svg>
                Home
            </a><span>›</span>
            @if ($category->parent)
                <a href="{{ route('category.show', $category->parent->slug) }}">{{ $category->parent->name }}</a><span>›</span>
            @endif
            <span style="color:var(--text)">{{ $category->name }}</span>
        </div>

        <h1 class="cp-h1">{{ $category->header_title ?: $category->name }}</h1>

        @if (filled($category->header_description))
            <p class="cp-intro">{{ $category->header_description }}</p>
        @endif

        <form id="cf" method="GET" action="{{ route('category.show', $category->slug) }}">
            <div class="cp-veil" id="cp-veil"></div>

            <div class="cp-layout">
                <aside class="cp-side" id="cp-side">
                    <div class="cp-side-head">
                        <b>Filters</b>
                        @if ($filtered)
                            <a href="{{ route('category.show', $category->slug) }}">Clear all</a>
                        @endif
                    </div>

                    @if ($maxBound > $minBound)
                        <details class="cp-group" open>
                            <summary>Filter by price
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M18 15l-6-6-6 6" />
                                </svg>
                            </summary>
                            <div class="cp-body" id="pf" data-min="{{ $minBound }}" data-max="{{ $maxBound }}">
                                <div class="pf-inputs">
                                    <input type="number" name="price_min" id="pf-min" value="{{ $priceMin }}"
                                        min="{{ $minBound }}" max="{{ $maxBound }}">
                                    <i>-</i>
                                    <input type="number" name="price_max" id="pf-max" value="{{ $priceMax }}"
                                        min="{{ $minBound }}" max="{{ $maxBound }}">
                                </div>
                                <div class="pf-slider">
                                    <div class="pf-track">
                                        <div class="pf-fill" id="pf-fill"></div>
                                    </div>
                                    <input type="range" id="pf-r-min" min="{{ $minBound }}" max="{{ $maxBound }}"
                                        step="{{ $step }}" value="{{ $priceMin }}">
                                    <input type="range" id="pf-r-max" min="{{ $minBound }}" max="{{ $maxBound }}"
                                        step="{{ $step }}" value="{{ $priceMax }}">
                                </div>
                                <div class="pf-label" id="pf-label"></div>
                            </div>
                        </details>
                    @endif

                    @if ($brands->count())
                        <details class="cp-group" open>
                            <summary>Brand
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M18 15l-6-6-6 6" />
                                </svg>
                            </summary>
                            <div class="cp-body">
                                @foreach ($brands as $b)
                                    <label class="pf-brand">
                                        <input type="checkbox" name="brand[]" value="{{ $b->id }}" @checked(in_array($b->id, $selectedBrands, true))>
                                        {{ $b->name }}
                                    </label>
                                @endforeach
                            </div>
                        </details>
                    @endif
                </aside>

                                <section id="products">
                                    <div class="cp-main-head">
                                        <div>
                                            <h2>{{ $category->name }}</h2>
                                            <p>{{ number_format($products->total()) }} items found in {{ $category->name }}</p>
                                        </div>

                                        <div style="display:flex;gap:10px;align-items:center">
                                            <button type="button" class="cp-filter-btn" id="cp-open">Filters</button>
                                            <select name="sort" class="cp-sort" aria-label="Sort by"
                                                onchange="document.getElementById('cf').requestSubmit()">
                                                @foreach ($sorts as $key => $label)
                                                    <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    @if ($products->count())
                                        <div class="cp-grid">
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
                                        <div class="cp-empty">No products match these filters.
                                            @if ($filtered)
                                                <div style="margin-top:10px"><a href="{{ route('category.show', $category->slug) }}"
                                                        style="color:var(--primary)">Clear filters</a></div>
                                            @endif
                                        </div>
                                    @endif
                                </section>
                                </div>
                                </form>

                                @if (filled(trim(strip_tags((string) $category->description))))
                                    <div class="cp-about">{!! $category->description !!}</div>
                                @endif
                                </div>

                                @include('partials.listing-scripts')

                                @php
                                    $trkItems = $products->getCollection()->map(function ($p) use ($category) {
                                        $regular = (float) $p->regular_price;
                                        $sale = $p->sale_price !== null ? (float) $p->sale_price : null;

                                        if ($regular <= 0 && $p->relationLoaded('variations') && $p->variations->count()) {
                                            $regular = (float) $p->variations->min('regular_price');
                                            $minSale = $p->variations->filter(fn($v) => $v->sale_price !== null && $v->sale_price > 0)->min('sale_price');
                                            $sale = $minSale !== null ? (float) $minSale : null;
                                        }

                                        $price = ($sale !== null && $sale > 0 && $sale < $regular) ? $sale : $regular;

                                        $b = $p->brand;

                                        return [
                                            'id' => $p->id,
                                            'name' => $p->name,
                                            'price' => $price,
                                            'qty' => 1,
                                            'category' => $category->name,
                                            'brand' => collect([$b?->name, filled($b?->sold_by) ? 'Sold by: ' . $b->sold_by : null])->filter()->implode(' | '),
                                        ];
                                    })->values();
                                @endphp
                                <script>
                                    if (window.trk) {
                                        trk.categoryView({{ $category->id }}, @json($category->name), @json($trkItems));
                                    }
                                </script>

                                <script>
                                    (function () {
                                        var form = document.getElementById('cf');

                                        // Brand checkboxes apply immediately
                                        form.querySelectorAll('input[name="brand[]"]').forEach(function (c) {
                                            c.addEventListener('change', function () { form.requestSubmit(); });
                                        });

                                        // Don't send price values that are just the full range
                                        form.addEventListener('submit', function () {
                                            var pf = document.getElementById('pf');

                                            if (!pf) { return; }

                                            var mn = document.getElementById('pf-min'), mx = document.getElementById('pf-max');

                                            if (parseInt(mn.value, 10) <= parseInt(pf.dataset.min, 10)) { mn.disabled = true; }
                                            if (parseInt(mx.value, 10) >= parseInt(pf.dataset.max, 10)) { mx.disabled = true; }
                                        });

                                        // Price slider
                                        var pf = document.getElementById('pf');

                                        if (pf) {
                                            var MIN = parseInt(pf.dataset.min, 10), MAX = parseInt(pf.dataset.max, 10);
                                            var nMin = document.getElementById('pf-min'), nMax = document.getElementById('pf-max');
                                            var rMin = document.getElementById('pf-r-min'), rMax = document.getElementById('pf-r-max');
                                            var fill = document.getElementById('pf-fill'), label = document.getElementById('pf-label');
                                            var fmt = function (n) { return '৳' + Number(n).toLocaleString('en-US'); };

                                            function paint() {
                                                var a = parseInt(rMin.value, 10), b = parseInt(rMax.value, 10);

                                                fill.style.left = ((a - MIN) / (MAX - MIN) * 100) + '%';
                                                fill.style.right = (100 - (b - MIN) / (MAX - MIN) * 100) + '%';
                                                label.textContent = 'Price: ' + fmt(a) + ' - ' + fmt(b);
                                            }

                                            function fromRange(which) {
                                                var a = parseInt(rMin.value, 10), b = parseInt(rMax.value, 10);

                                                if (a > b) {
                                                    if (which === 'min') { rMin.value = b; a = b; } else { rMax.value = a; b = a; }
                                                }

                                                nMin.value = a;
                                                nMax.value = b;
                                                paint();
                                            }

                                            function fromNumber() {
                                                var a = Math.max(MIN, Math.min(MAX, parseInt(nMin.value, 10) || MIN));
                                                var b = Math.max(MIN, Math.min(MAX, parseInt(nMax.value, 10) || MAX));

                                                if (a > b) { var t = a; a = b; b = t; }

                                                nMin.value = a; nMax.value = b; rMin.value = a; rMax.value = b;
                                                paint();
                                                paint();
                                                form.requestSubmit();
                                            }

                                            rMin.addEventListener('input', function () { fromRange('min'); });
                                            rMax.addEventListener('input', function () { fromRange('max'); });
                                            rMin.addEventListener('change', function () { form.requestSubmit(); });
                                            rMax.addEventListener('change', function () { form.requestSubmit(); });
                                            nMin.addEventListener('change', fromNumber);
                                            nMax.addEventListener('change', fromNumber);

                                            paint();
                                        }

                                        // Mobile filter drawer
                                        var side = document.getElementById('cp-side'), veil = document.getElementById('cp-veil'), open = document.getElementById('cp-open');

                                        function toggle(on) { side.classList.toggle('open', on); veil.classList.toggle('open', on); }

                                        if (open) { open.addEventListener('click', function () { toggle(true); }); }
                                        veil.addEventListener('click', function () { toggle(false); });
                                    })();
                                </script>
@endsection
