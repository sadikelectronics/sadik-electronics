@extends('layouts.store')
@section('title', ($product->seo_title ?: $product->name) . ' | ' . \App\Models\SiteSetting::current()->site_name)

@section('meta_description', data_get($product, 'seo_description') ?: \Illuminate\Support\Str::limit(strip_tags((string) data_get($product, 'description')), 160))
@section('og_type', 'product')
@section('og_image', $images->first())

@push('seo')
    @php
$ld = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->name,
    'image' => $images->values()->all(),
    'description' => \Illuminate\Support\Str::limit(strip_tags((string) data_get($product, 'description')), 300, ''),
    'sku' => (string) (data_get($product, 'sku') ?: $product->id),
    'offers' => [
        '@type' => 'Offer',
        'url' => url()->current(),
        'priceCurrency' => 'BDT',
        'price' => (string) round($price),
        'itemCondition' => 'https://schema.org/NewCondition',
        'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        'shippingDetails' => [
            '@type' => 'OfferShippingDetails',
            'shippingRate' => [
                '@type' => 'MonetaryAmount',
                'value' => 0,
                'currency' => 'BDT',
            ],
            'shippingDestination' => [
                '@type' => 'DefinedRegion',
                'addressCountry' => 'BD',
            ],
            'deliveryTime' => [
                '@type' => 'ShippingDeliveryTime',
                'handlingTime' => [
                    '@type' => 'QuantitativeValue',
                    'minValue' => 0,
                    'maxValue' => 1,
                    'unitCode' => 'DAY',
                ],
                'transitTime' => [
                    '@type' => 'QuantitativeValue',
                    'minValue' => 1,
                    'maxValue' => 5,
                    'unitCode' => 'DAY',
                ],
            ],
        ],
        'hasMerchantReturnPolicy' => [
            '@type' => 'MerchantReturnPolicy',
            'applicableCountry' => 'BD',
            'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
            'merchantReturnDays' => 7,
            'returnMethod' => 'https://schema.org/ReturnByMail',
            'returnFees' => 'https://schema.org/FreeReturn',
        ],
    ],
];

if ($product->brand?->name) {
    $ld['brand'] = ['@type' => 'Brand', 'name' => $product->brand->name];
}

if ($reviewCount > 0) {
    $ld['aggregateRating'] = [
        '@type' => 'AggregateRating',
        'ratingValue' => (string) round($avgRating, 1),
        'reviewCount' => (int) $reviewCount,
    ];
}

$crumbList = [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
];

foreach ($crumbs as $i => $crumb) {
    $crumbList[] = array_filter([
        '@type' => 'ListItem',
        'position' => $i + 2,
        'name' => $crumb['label'],
        'item' => empty($crumb['url']) ? null : url($crumb['url']),
    ]);
}

$flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
    @endphp
    <script type="application/ld+json">{!! json_encode($ld, $flags) !!}</script>
    <script
        type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $crumbList], $flags) !!}</script>
@endpush

@push('styles')
    <style>
        html {
            scroll-behavior: smooth;
        }

        .pd-crumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            padding: 18px 0 14px;
            font: 500 15px Inter, sans-serif;
            color: var(--text);
        }

        .pd-crumbs a {
            color: var(--text);
        }

        .pd-crumbs a:hover {
            color: var(--primary);
        }

        .pd-crumbs svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .pd-crumbs .home svg {
            fill: var(--text);
            stroke: none;
            width: 18px;
            height: 18px;
        }

        .pd-crumbs .sep {
            opacity: .6;
            display: inline-flex;
        }

        .pd-crumbs .last {
            font-weight: 600;
        }

        .pd-card {
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            gap: 36px;
            align-items: start;
        }

        /* let every column shrink instead of pushing the page wider */
        .pd-card>*,
        .pd-gallery,
        .pd-thumbwrap,
        .pd-thumbs,
        .pd-info {
            min-width: 0;
        }

        /* Gallery */
        .pd-gallery {
            --gh: min(560px, 92vw);
            display: grid;
            grid-template-columns: 96px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
            align-content: start;
        }

        .pd-gallery.solo {
            grid-template-columns: minmax(0, 1fr);
        }

        .pd-thumbwrap {
            height: var(--gh);
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-height: 0;
        }

        .pd-thumbs {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            overflow: hidden;
            padding: 2px;
        }

        .pd-thumb {
            width: 88px;
            height: 88px;
            flex-shrink: 0;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            padding: 6px;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: border-color .15s;
        }

        .pd-thumb img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .pd-thumb:hover,
        .pd-thumb.on {
            border-color: var(--primary);
            box-shadow: 0 0 0 1px var(--primary);
        }

        .pd-arrows {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .pd-arrows button {
            flex: 1;
            height: 38px;
            border: 0;
            border-radius: 8px;
            background: #EEF2F1;
            color: #374151;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: .15s;
        }

        .pd-arrows button:hover:not(:disabled) {
            background: var(--primary);
            color: #fff;
        }

        .pd-arrows button:disabled {
            background: #F3F4F6;
            color: #C4C9CF;
            cursor: not-allowed;
        }

        .pd-arrows svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .pd-main {
            position: relative;
            width: 100%;
            height: var(--gh);
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            display: grid;
            place-items: center;
            cursor: zoom-in;
        }

        .pd-main img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            transition: transform .12s ease-out;
            will-change: transform;
            user-select: none;
            -webkit-user-drag: none;
        }

        .pd-noimg {
            color: #C4C9CF;
        }

        .pd-noimg svg {
            width: 72px;
            height: 72px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.4;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Info column */
        .pd-info {
            min-width: 0;
        }

        .pd-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }

        .pd-head h1 {
            margin: 0;
            font: 700 30px/1.25 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .pd-heart {
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            color: #C4C9CF;
            transition: .15s;
        }

        .pd-heart:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .pd-heart.on {
            color: var(--accent);
            border-color: var(--accent);
            background: #FFF3EE;
        }

        .pd-heart svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
            stroke: none;
        }

        .pd-tools {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .pd-compare {
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            color: #9CA3AF;
            transition: .15s;
        }

        .pd-compare:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .pd-compare.on {
            color: var(--primary);
            border-color: var(--primary);
            background: #E6F4F1;
        }

        .pd-compare svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .pd-brand {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            margin-top: 14px;
            font: 500 17px Inter, sans-serif;
        }

        .pd-brand b {
            font-weight: 600;
        }

        .pd-brand .div {
            margin: 0 8px;
            color: var(--muted);
        }

        .pd-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 12px 0 16px;
        }

        .pd-stars {
            display: inline-flex;
            gap: 2px;
        }

        .pd-stars svg {
            width: 20px;
            height: 20px;
            fill: #D1D5DB;
            stroke: none;
        }

        .pd-stars svg.on {
            fill: #F59E0B;
        }

        .pd-rating a {
            color: #B91C1C;
            font: 500 16px Inter, sans-serif;
        }

        .pd-rating a:hover {
            text-decoration: underline;
        }

        .pd-row {
            border-top: 1px solid var(--border);
            padding: 16px 0;
        }

        .pd-price-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .pd-price-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .pd-price {
            font: 800 32px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .pd-old {
            font: 500 20px Inter, sans-serif;
            color: var(--muted);
            text-decoration: line-through;
        }

        .pd-chip {
            border-radius: 99px;
            padding: 6px 14px;
            font: 600 13.5px Inter, sans-serif;
        }

        .pd-chip.off {
            background: #DDF3EE;
            color: #0B5E56;
        }

        .pd-chip.in {
            background: #DDF3EE;
            color: #0B5E56;
            font-size: 15px;
        }

        .pd-chip.out {
            background: #FEE2E2;
            color: #991B1B;
            font-size: 15px;
        }

        .pd-points {
            font: 500 16px Inter, sans-serif;
        }

        .pd-warranty {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font: 400 17px/1.7 Inter, sans-serif;
        }

        .pd-warranty b.label {
            flex: none;
        }

        .pd-wtext {
            flex: 1;
            min-width: 0;
        }

        .pd-wtext> :first-child {
            margin-top: 0;
        }

        .pd-wtext> :last-child {
            margin-bottom: 0;
        }

        .pd-warranty b.label {
            font-weight: 600;
        }

        .pd-warranty p {
            margin: 4px 0;
        }

        .pd-warranty>p:first-of-type {
            display: inline;
            margin: 0;
        }

        .pd-warranty ul,
        .pd-warranty ol {
            margin: 4px 0;
            padding-left: 22px;
        }

        .pd-qty-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .pd-qty {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pd-qty>b {
            font: 600 17px Inter, sans-serif;
        }

        .pd-stepper {
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: 4px;
        }

        .pd-stepper button {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 0;
            background: #DDF3EE;
            color: var(--primary);
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .pd-stepper button:hover {
            background: var(--primary);
            color: #fff;
        }

        .pd-stepper input {
            width: 44px;
            border: 0;
            text-align: center;
            font: 600 17px Inter, sans-serif;
            background: transparent;
            padding: 0;
            outline: none;
            -moz-appearance: textfield;
        }

        .pd-stepper input::-webkit-outer-spin-button,
        .pd-stepper input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .pd-share {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pd-share>b {
            font: 600 17px Inter, sans-serif;
            margin-right: 4px;
        }

        .pd-share a,
        .pd-share button {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1.5px solid var(--primary);
            background: #fff;
            color: var(--primary);
            display: grid;
            place-items: center;
            cursor: pointer;
            padding: 0;
            transition: .15s;
        }

        .pd-share a:hover,
        .pd-share button:hover {
            background: var(--primary);
            color: #fff;
        }

        .pd-share svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .pd-btns {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 18px;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        .pd-btn {
            height: 62px;
            border: 0;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font: 600 21px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background .15s;
        }

        .pd-btn:hover {
            background: var(--secondary);
        }

        .pd-btn svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .pd-btn[disabled] {
            background: #9CA3AF;
            cursor: not-allowed;
        }

        .pd-banner {
            display: block;
            margin-top: 22px;
            border-radius: 6px;
            overflow: hidden;
        }

        .pd-banner img {
            width: 100%;
            height: auto;
            display: block;
        }

        .pd-gallery .pd-banner {
            grid-column: 1 / -1;
            margin-top: 12px;
        }

        .pd-toast {
            position: fixed;
            left: 50%;
            bottom: 28px;
            transform: translateX(-50%) translateY(20px);
            background: #111827;
            color: #fff;
            padding: 12px 22px;
            border-radius: 99px;
            font: 500 14.5px Inter, sans-serif;
            opacity: 0;
            pointer-events: none;
            transition: .25s;
            z-index: 200;
        }

        .pd-toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* ---------- Tablet ---------- */
        @media (max-width: 960px) {
            .pd-card {
                grid-template-columns: minmax(0, 1fr);
                gap: 20px;
                padding: 16px;
            }

            .pd-head h1 {
                font-size: 24px;
            }
        }

        /* toast above the bottom bar */
        @media (max-width: 900px) {
            .pd-toast {
                bottom: 90px;
            }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 560px) {
            .pd-card {
                padding: 12px;
                border-radius: 12px;
            }

            /* gallery: image on top, thumbnails in one swipe row */
            .pd-gallery {
                --gh: min(420px, calc(100vw - 56px));
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }

            .pd-thumbwrap {
                order: 2;
                height: auto;
            }

            .pd-thumbs {
                flex-direction: row;
                overflow-x: auto;
                overflow-y: hidden;
                scrollbar-width: none;
            }

            .pd-thumbs::-webkit-scrollbar {
                display: none;
            }

            .pd-arrows {
                display: none !important;
            }

            .pd-gallery .pd-banner {
                order: 3;
                margin-top: 0;
            }

            .pd-thumb {
                width: 64px;
                height: 64px;
                border-radius: 10px;
                padding: 4px;
            }

            /* title + heart */
            .pd-head {
                gap: 10px;
            }

            .pd-head h1 {
                font-size: 16.5px;
                line-height: 1.35;
            }

            .pd-tools {
                gap: 6px;
            }

            .pd-heart,
            .pd-compare {
                width: 30px;
                height: 30px;
            }

            .pd-heart svg,
            .pd-compare svg {
                width: 15px;
                height: 15px;
            }

            /* brand / sold by */
            .pd-brand {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 2px 0;
                margin-top: 8px;
                font-size: 13px;
            }

            .pd-brand .div {
                display: inline;
                margin: 0 6px;
            }

            /* rating */
            .pd-rating {
                gap: 8px;
                margin: 10px 0 12px;
            }

            .pd-stars svg {
                width: 16px;
                height: 16px;
            }

            .pd-rating a {
                font-size: 14px;
            }

            /* price */
            .pd-row {
                padding: 12px 0;
            }

            .pd-price-left {
                flex-wrap: nowrap;
                gap: 6px;
            }

            .pd-price {
                font-size: 20px;
                white-space: nowrap;
            }

            .pd-old {
                font-size: 13px;
                white-space: nowrap;
            }

            .pd-chip,
            .pd-chip.in,
            .pd-chip.out {
                padding: 3px 8px;
                font-size: 11px;
                white-space: nowrap;
            }

            .pd-points {
                font-size: 14px;
            }

            .pd-warranty {
                font-size: 15px;
                line-height: 1.6;
            }

            /* quantity + share */
            .pd-qty-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .pd-qty>b,
            .pd-share>b {
                font-size: 15px;
            }

            .pd-stepper button {
                width: 32px;
                height: 32px;
                font-size: 20px;
            }

            .pd-stepper input {
                width: 38px;
                font-size: 15px;
            }

            .pd-share {
                width: 100%;
                flex-wrap: wrap;
                gap: 8px;
                border-top: 1px solid var(--border);
                padding-top: 12px;
            }

            .pd-share a,
            .pd-share button {
                width: 34px;
                height: 34px;
            }

            .pd-share svg {
                width: 17px;
                height: 17px;
            }

            /* Add To Cart / Buy Now */
            .pd-btns {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 10px;
                padding-top: 14px;
            }

            .pd-btn {
                height: 48px;
                padding: 0 8px;
                gap: 6px;
                font-size: 15px;
                white-space: nowrap;
            }

            .pd-btn svg {
                width: 20px;
                height: 20px;
            }
        }

        @media (max-width: 360px) {
            .pd-price {
                font-size: 19px;
            }

            .pd-old {
                font-size: 12px;
            }

            .pd-chip,
            .pd-chip.in,
            .pd-chip.out {
                padding: 3px 6px;
                font-size: 10.5px;
            }
        }
    </style>
@endpush

@section('content')

        {{-- Breadcrumb --}}
        <nav class="pd-crumbs" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="home" aria-label="Home">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3 2 12h3v8h5v-5h4v5h5v-8h3z" />
                </svg>
            </a>
            <a href="{{ url('/') }}">Home</a>

            @foreach ($crumbs as $crumb)
                <span class="sep"><svg viewBox="0 0 24 24">
                        <path d="m9 6 6 6-6 6" />
                    </svg></span>
                @if (empty($crumb['url']))
                    <span class="{{ $loop->last ? 'last' : '' }}">{{ $crumb['label'] }}</span>
                @else
                    <a href="{{ url($crumb['url']) }}" class="{{ $loop->last ? 'last' : '' }}">{{ $crumb['label'] }}</a>
                @endif
            @endforeach
        </nav>

        <section class="pd-card">
            {{-- Left: gallery + banner --}}
            <div class="pd-gallery {{ $images->count() > 1 ? '' : 'solo' }}">
                @if ($images->count() > 1)
                    <div class="pd-thumbwrap">
                        <div class="pd-thumbs" id="pd-thumbs">
                            @foreach ($imagesMain as $url)
                                <button type="button" class="pd-thumb {{ $loop->first ? 'on' : '' }}" data-src="{{ $url }}"
                                    aria-label="Image {{ $loop->iteration }}">
                                    <img src="{{ $imagesThumb[$loop->index] ?? $url }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                        <div class="pd-arrows" id="pd-arrows">
                            <button type="button" id="pd-up" aria-label="Scroll up"><svg viewBox="0 0 24 24">
                                    <path d="m6 15 6-6 6 6" />
                                </svg></button>
                            <button type="button" id="pd-down" aria-label="Scroll down"><svg viewBox="0 0 24 24">
                                    <path d="m6 9 6 6 6-6" />
                                </svg></button>
                        </div>
                    </div>
                @endif

                <div class="pd-main" id="pd-main">
                    @if ($images->isNotEmpty())
                        <img id="pd-main-img" src="{{ $imagesMain->first() }}" alt="{{ $product->name }}" fetchpriority="high"
                            decoding="async">
                    @else
                        <div class="pd-noimg">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                <circle cx="9" cy="9" r="2" />
                                <path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21" />
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Banner (set in Site Setting → Product Page) --}}
                @if ($banner)
                    @if ($bannerLink)
                        <a class="pd-banner" href="{{ $bannerLink }}" aria-label="View offer"><img src="{{ $banner }}" alt=""
                                loading="lazy" decoding="async"></a>
                    @else
                        <div class="pd-banner"><img src="{{ $banner }}" alt="" loading="lazy" decoding="async"></div>
                    @endif
                @endif
            </div>

            {{-- Right: product info --}}
            <div class="pd-info">
                <div class="pd-head">
                    <h1 class="notranslate" translate="no">{{ $product->name }}</h1>
                    <div class="pd-tools">
                        <button type="button" class="pd-compare" id="pd-compare" aria-label="Compare" title="Compare">
                            <svg viewBox="0 0 24 24">
                                <path d="M7 7h13" />
                                <path d="M16 3l4 4-4 4" />
                                <path d="M17 17H4" />
                                <path d="M8 13l-4 4 4 4" />
                            </svg>
                        </button>
                        <button type="button" class="pd-heart {{ in_array($product->id, \App\Models\Wishlist::idsFor()) ? 'on' : '' }}"
                            id="pd-heart" aria-label="Add to wishlist">
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                        </button>
                    </div>
                    </div>

                    @php
    $brandName = $product->brand?->name;
    $soldBy = trim((string) $product->brand?->sold_by);
                    @endphp
                    @if ($brandName || $soldBy)
                        <div class="pd-brand">
                            @if ($brandName)<span><b>Brand</b> : {{ $brandName }}</span>@endif
                            @if ($brandName && $soldBy)<span class="div">|</span>@endif
                            @if ($soldBy)<span><b>Sold by</b>: {{ $soldBy }}</span>@endif
                        </div>
                    @endif

                    <div class="pd-rating">
                        <span class="pd-stars" role="img" aria-label="{{ $avgRating }} out of 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="{{ $i <= round($avgRating) ? 'on' : '' }}" viewBox="0 0 24 24">
                                    <polygon
                                        points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            @endfor
                        </span>
                        <a href="#reviews">({{ $reviewCount }} Customer
                            {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})</a>
                    </div>

                    {{-- Price --}}
                    <div class="pd-row pd-price-row">
                        <div class="pd-price-left">
                            <span class="pd-price" id="pd-price">৳{{ number_format($price) }}</span>
                            @if ($onSale)
                                <span class="pd-old" id="pd-old">৳{{ number_format($regular) }}</span>
                                <span class="pd-chip off" id="pd-off">-{{ $discount }}% OFF</span>
                            @endif
                            <span class="pd-chip {{ $inStock ? 'in' : 'out' }}"
                                id="pd-stock">{{ $inStock ? 'In Stock' : 'Out of Stock' }}</span>
                        </div>
                        @if ($points > 0)
                            <div class="pd-points" id="pd-points">Earn {{ number_format($points) }} Reward Points</div>
                        @endif
                    </div>

                    {{-- EMI --}}
                    @include('product.partials.emi')

                    {{-- Warranty --}}
                    @if (trim(strip_tags((string) $product->warranty_description)) !== '')
                        <div class="pd-row pd-warranty">
                            <b class="label">Warranty :</b>
                            <div class="pd-wtext">
                                {!! strip_tags($product->warranty_description, '<p><br><strong><b><em><i><ul><ol><li><a><span>') !!}
                            </div>
                        </div>
                    @endif

                    {{-- Color / options --}}
                    @include('product.partials.variations')

                    {{-- Quantity + share --}}
                    @php
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($product->name);
                    @endphp
                    <div class="pd-row pd-qty-row">
                        <div class="pd-qty">
                            <b>Quantity:</b>
                            <div class="pd-stepper">
                                <button type="button" id="pd-minus" aria-label="Decrease">−</button>
                                <input type="number" id="pd-qty" value="1" min="1" max="99" inputmode="numeric" aria-label="Quantity">
                                <button type="button" id="pd-plus" aria-label="Increase">+</button>
                            </div>
                        </div>

                        <div class="pd-share">
                            <b>Share:</b>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                                aria-label="Share on Facebook">
                                <svg viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                </svg>
                            </a>
                            <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                                aria-label="Share on WhatsApp">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" />
                                    <path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" />
                                </svg>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener"
                                aria-label="Share on LinkedIn">
                                <svg viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                                    <rect x="2" y="9" width="4" height="12" />
                                    <circle cx="4" cy="4" r="2" />
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank"
                                rel="noopener" aria-label="Share on X">
                                <svg viewBox="0 0 24 24">
                                    <path d="M4 4l16 16M20 4L4 20" />
                                </svg>
                            </a>
                            <button type="button" id="pd-copy" aria-label="Copy link">
                                <svg viewBox="0 0 24 24">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    @include('product.partials.installation')

                    {{-- Buttons --}}
                    <div class="pd-btns">
                        <button type="button" class="pd-btn" id="pd-add" @disabled(!$inStock)>
                            <svg viewBox="0 0 24 24">
                                <circle cx="9" cy="20" r="1.5" />
                                <circle cx="18" cy="20" r="1.5" />
                                <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
                            </svg>
                            Add To Cart
                        </button>
                        <button type="button" class="pd-btn" id="pd-buy" @disabled(!$inStock)>
                            <svg viewBox="0 0 24 24">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            Buy Now
                        </button>
                    </div>

                    @include('product.partials.stock-alert')

                    </div>
                    </section>

                    @include('product.partials.bottom')
                    @include('product.partials.more-products')

                    <div class="pd-toast" id="pd-toast"></div>

                    <script>
                        (function () {
                            // ----- Gallery: hover thumbnails, centred image, zoom inside the box -----
                            var box = document.getElementById('pd-main');
                            var img = document.getElementById('pd-main-img');
                            var thumbs = document.querySelectorAll('.pd-thumb');
                            var strip = document.getElementById('pd-thumbs');
                            var arrowRow = document.getElementById('pd-arrows');
                            var up = document.getElementById('pd-up');
                            var down = document.getElementById('pd-down');
                            var canHover = window.matchMedia('(hover: hover)').matches;
                            var shift = { x: 0, y: 0 };
                            var zoom = 1;

                            function paint() {
                                if (img) img.style.transform = 'translate(' + shift.x + 'px,' + shift.y + 'px) scale(' + zoom + ')';
                            }

                            // Centre the product in the box even when the photo has uneven blank space around it.
                            function centre() {
                                shift = { x: 0, y: 0 };
                                try {
                                    var w = img.naturalWidth, h = img.naturalHeight;
                                    if (!w || !h) { paint(); return; }

                                    var k = Math.min(1, 240 / Math.max(w, h));
                                    var cw = Math.max(1, Math.round(w * k)), ch = Math.max(1, Math.round(h * k));
                                    var c = document.createElement('canvas');
                                    c.width = cw; c.height = ch;
                                    var ctx = c.getContext('2d', { willReadFrequently: true });
                                    ctx.drawImage(img, 0, 0, cw, ch);
                                    var d = ctx.getImageData(0, 0, cw, ch).data;

                                    var minX = cw, maxX = -1, minY = ch, maxY = -1;
                                    for (var y = 0; y < ch; y++) {
                                        for (var x = 0; x < cw; x++) {
                                            var i = (y * cw + x) * 4;
                                            var solid = d[i + 3] > 30 && !(d[i] > 240 && d[i + 1] > 240 && d[i + 2] > 240);
                                            if (solid) {
                                                if (x < minX) minX = x;
                                                if (x > maxX) maxX = x;
                                                if (y < minY) minY = y;
                                                if (y > maxY) maxY = y;
                                            }
                                        }
                                    }

                                    if (maxX >= 0) {
                                        var s = Math.min(box.clientWidth / w, box.clientHeight / h); // "contain" scale
                                        shift.x = (0.5 - ((minX + maxX + 1) / 2) / cw) * w * s;
                                        shift.y = (0.5 - ((minY + maxY + 1) / 2) / ch) * h * s;
                                    }
                                } catch (e) {
                                    shift = { x: 0, y: 0 };
                                }
                                paint();
                            }

                            // Used by thumbnails and by the variation picker.
                            window.pdSetImage = function (url) {
                                if (!url || !img) return;
                                thumbs.forEach(function (t) { t.classList.toggle('on', t.dataset.src === url); });
                                if (img.getAttribute('src') === url) return;
                                zoom = 1;
                                shift = { x: 0, y: 0 };
                                paint();
                                img.src = url;
                            };

                            if (img) {
                                img.addEventListener('load', centre);
                                if (img.complete) centre();
                            }

                            thumbs.forEach(function (t) {
                                t.addEventListener('mouseenter', function () { window.pdSetImage(t.dataset.src); });
                                t.addEventListener('click', function () { window.pdSetImage(t.dataset.src); });
                            });

                            // Zoom inside the image box only. The box clips anything outside it.
                            if (box && img) {
                                if (canHover) {
                                    box.addEventListener('mousemove', function (e) {
                                        var r = box.getBoundingClientRect();
                                        img.style.transformOrigin = (((e.clientX - r.left) / r.width) * 100) + '% ' + (((e.clientY - r.top) / r.height) * 100) + '%';
                                        zoom = 2;
                                        paint();
                                    });
                                    box.addEventListener('mouseleave', function () { zoom = 1; paint(); });
                                } else {
                                    box.style.cursor = 'default';
                                }
                            }

                            // Thumbnail arrows
                            function arrows() {
                                if (!strip || !arrowRow) return;
                                arrowRow.style.display = 'flex';                       // measure with the arrows visible
                                var overflow = strip.scrollHeight > strip.clientHeight + 2;
                                arrowRow.style.display = overflow ? 'flex' : 'none';
                                up.disabled = strip.scrollTop <= 1;
                                down.disabled = strip.scrollTop + strip.clientHeight >= strip.scrollHeight - 1;
                            }
                            if (strip && up && down) {
                                up.addEventListener('click', function () { strip.scrollBy({ top: -200, behavior: 'smooth' }); });
                                down.addEventListener('click', function () { strip.scrollBy({ top: 200, behavior: 'smooth' }); });
                                strip.addEventListener('scroll', arrows);
                                window.addEventListener('resize', arrows);
                                window.addEventListener('load', arrows);
                                arrows();
                            }

                            // ----- Toast -----
                            var toast = document.getElementById('pd-toast'), toastTimer;
                            window.pdToast = function (msg) {
                                toast.textContent = msg;
                                toast.classList.add('show');
                                clearTimeout(toastTimer);
                                toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 2200);
                            };

                            // ----- Quantity -----
                            var qty = document.getElementById('pd-qty');
                            function clamp() {
                                var v = parseInt(qty.value, 10);
                                if (isNaN(v) || v < 1) v = 1;
                                if (v > 99) v = 99;
                                qty.value = v;
                            }
                            document.getElementById('pd-minus').addEventListener('click', function () { qty.value = (parseInt(qty.value, 10) || 1) - 1; clamp(); });
                            document.getElementById('pd-plus').addEventListener('click', function () { qty.value = (parseInt(qty.value, 10) || 1) + 1; clamp(); });
                            qty.addEventListener('change', clamp);
                            window.pdQty = function () { clamp(); return parseInt(qty.value, 10); };

                            // ----- Copy link -----
                            document.getElementById('pd-copy').addEventListener('click', function () {
                                var url = window.location.href;
                                if (navigator.clipboard) {
                                    navigator.clipboard.writeText(url).then(function () { window.pdToast('Link copied'); });
                                } else {
                                    var t = document.createElement('input');
                                    t.value = url; document.body.appendChild(t); t.select();
                                    document.execCommand('copy'); document.body.removeChild(t);
                                    window.pdToast('Link copied');
                                }
                            });

                            // ----- Wishlist placeholder -----
                            document.getElementById('pd-heart').addEventListener('click', function () {
                                var heart = this;

                                fetch('{{ route('wishlist.toggle') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ product_id: {{ $product->id }} })
                                })
                                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                                    .then(function (res) {
                                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                                        if (!res.ok) { window.pdToast(res.j.message || 'Could not update wishlist'); return; }

                                        heart.classList.toggle('on', !!res.j.wished);
                                        window.pdToast(res.j.message);
                                    })
                                    .catch(function () { window.pdToast('Something went wrong. Try again.'); });
                            });

                            // ----- Compare (up to 2 products, saved in the browser) -----
                            var cmp = document.getElementById('pd-compare');
                            var cmpId = {{ $product->id }};
                            function cmpPaint() { cmp.classList.toggle('on', !!(window.sxCompare && sxCompare.has(cmpId))); }
                            cmpPaint();

                            cmp.addEventListener('click', function () {
                                if (!window.sxCompare) return;

                                // already selected: click again to remove
                                if (sxCompare.has(cmpId)) {
                                    sxCompare.remove(cmpId);
                                    cmpPaint();
                                    window.pdToast('Removed from compare');
                                    return;
                                }

                                var r = sxCompare.add(cmpId);
                                cmpPaint();

                                if (r === 'ready') { window.location.href = sxCompare.url(); return; }
                                if (r === 'added') { window.pdToast('Added to compare. Pick one more product.'); return; }
                                if (r === 'full') {
                                    window.pdToast('You can compare two products at a time. Opening your list.');
                                    setTimeout(function () { window.location.href = sxCompare.url(); }, 1400);
                                }
                            });

                            // ----- Tracking (Meta Pixel + Google Analytics) -----
                            function pdItem() {
                                var el = document.getElementById('pd-price');
                                var unit = el ? parseFloat(el.textContent.replace(/[^0-9.]/g, '')) : 0;
                                return [{
                                    id: {{ $product->id }},
                                    name: @json($product->name),
                                    price: unit || {{ (float) $price }},
                                    qty: window.pdQty(),
                                    category: @json(data_get($product, 'category.name')),
                                    brand: @json(collect([$product->brand?->name, filled($product->brand?->sold_by) ? 'Sold by: ' . $product->brand->sold_by : null])->filter()->implode(' | '))
                                }];
                            }
                            window.pdTrackAdd = function () { if (window.trk) trk.addToCart(pdItem()); };
                            if (window.trk) trk.viewContent(pdItem());

                            // ----- Cart -----
                            function pdCart(buyNow) {
                                fetch('{{ route('cart.add') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({
                                        product_id: {{ $product->id }},
                                        variation_id: window.pdVariationId || null,
                                        quantity: window.pdQty(),
                                        installation_id: window.pdInstallation || null
                                    })
                                })
                                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                                    .then(function (res) {
                                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                                        if (!res.ok) { window.pdToast(res.j.message || 'Could not add to cart'); return; }

                                        window.pdTrackAdd();

                                        if (buyNow) { window.location.href = '{{ route('cart.index') }}'; return; }

                                        document.querySelectorAll('[data-cart-count]').forEach(function (el) { el.textContent = res.j.count; });
                                        window.pdToast('Added to cart');
                                    })
                                    .catch(function () { window.pdToast('Something went wrong. Try again.'); });
                            }

                            document.getElementById('pd-add').addEventListener('click', function () { pdCart(false); });
                            document.getElementById('pd-buy').addEventListener('click', function () { pdCart(true); });
                        })();
                    </script>
@endsection