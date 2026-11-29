@extends('layouts.store')
@section('title', ($q !== '' ? 'Search: ' . $q : 'Search') . ' — Sadik Electronics')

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

    <style>
        .sr-title {
            margin: 12px 0 22px;
            font: 800 44px/1.15 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            text-transform: capitalize;
        }

        @media (max-width: 900px) {
            .sr-title {
                font-size: 34px;
            }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 700px) {
            .cp-crumb {
                font-size: 13.5px;
                gap: 6px;
                flex-wrap: wrap;
            }

            .cp-crumb svg {
                width: 15px;
                height: 15px;
            }

            .sr-title {
                font-size: 24px;
                margin: 8px 0 14px;
            }

            /* items count + Filters + Sort By stay on one line */
            .cp-main-head {
                gap: 8px;
                padding-bottom: 10px;
                margin-bottom: 14px;
                flex-wrap: nowrap;
                align-items: center;
            }

            .cp-main-head>div:first-child {
                flex: 0 0 auto;
            }

            .cp-main-head>div:first-child p {
                font-size: 12.5px !important;
                line-height: 1.3;
                white-space: nowrap;
            }

            .cp-main-head>div:last-child {
                flex: 1 1 auto;
                min-width: 0;
                gap: 8px !important;
            }

            .cp-filter-btn {
                height: 38px;
                padding: 0 14px;
                font-size: 13.5px;
                flex: 0 0 auto;
            }

            .cp-sort {
                height: 38px;
                padding: 0 10px;
                font-size: 13.5px;
                flex: 1 1 auto;
                min-width: 0;
                width: 100%;
            }
        }
    </style>

    <div class="cp-wrap">
        <div class="cp-crumb">
            <a href="{{ url('/') }}" style="display:inline-flex;align-items:center;gap:6px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z" />
                </svg>
                Home
            </a><span>›</span>
            <span style="color:var(--text)">Search Result: <b>{{ ucwords($q) }}</b></span>
        </div>

        <h1 class="sr-title">{{ $q !== '' ? $q : 'Search' }}</h1>

        <form id="cf" method="GET" action="{{ route('search') }}">
            <input type="hidden" name="q" value="{{ $q }}">
            <div class="cp-veil" id="cp-veil"></div>

            <div class="cp-layout">
                <aside class="cp-side" id="cp-side">
                    <div class="cp-side-head">
                        <b>Filters</b>
                        @if ($filtered)
                            <a href="{{ route('search', ['q' => $q]) }}">Clear all</a>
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
                            <summary>By Brand
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M18 15l-6-6-6 6" />
                                </svg>
                            </summary>
                            <div class="cp-body">
                                @if ($brands->count() > 6)
                                    <input type="text" id="pf-find" class="pf-find" placeholder="Find a brand" autocomplete="off">
                                @endif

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

                <section>
                    <div class="cp-main-head">
                        <div>
                            <p style="margin:0;font-size:15px">{{ number_format($products->total()) }} items found</p>
                        </div>

                        <div style="display:flex;gap:10px;align-items:center">
                            <button type="button" class="cp-filter-btn" id="cp-open">Filters</button>
                            <select name="sort" class="cp-sort" aria-label="Sort by"
                                onchange="document.getElementById('cf').requestSubmit()">
                                <option value="" hidden @selected(!$sortChosen)>Sort By</option>
                                @foreach ($sorts as $key => $label)
                                    <option value="{{ $key }}" @selected($sortChosen && $sort === $key)>{{ $label }}</option>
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
                        <div class="cp-empty">
                            @if ($q === '')
                                Type a product, brand or category in the search box above.
                            @else
                                No products found for "<b>{{ $q }}</b>". Try a different word or check the spelling.
                                @if ($filtered)
                                    <div style="margin-top:10px"><a href="{{ route('search', ['q' => $q]) }}"
                                            style="color:var(--primary)">Clear filters</a></div>
                                @endif
                            @endif
                        </div>
                    @endif
                </section>
            </div>
        </form>
    </div>

    @include('partials.listing-scripts')
    @include('partials.filter-scripts')
@endsection