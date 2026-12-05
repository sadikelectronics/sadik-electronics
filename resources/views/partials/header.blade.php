@php
$customer = Auth::guard('customer')->user();
$logo = $site->logoUrl();
$cartUrl = Route::has('cart.index') ? route('cart.index') : '#';
$cartCount = $customer ? (int) app(\App\Services\CartService::class)->count() : 0;

// Keep only items that have a label; clean children recursively (max 3 levels).
$clean = function ($items) use (&$clean) {
    return collect($items ?? [])
        ->filter(fn($i) => !empty($i['label']))
        ->map(function ($i) use (&$clean) {
            $i['children'] = $clean($i['children'] ?? [])->all();
            return $i;
        })
        ->values();
};
$menu = $clean($site->header_menu);

$current = rtrim(url()->current(), '/');
$isOn = function ($item) use (&$isOn, $current) {
    if (!empty($item['url']) && rtrim(url($item['url']), '/') === $current) {
        return true;
    }
    foreach ($item['children'] ?? [] as $child) {
        if ($isOn($child)) {
            return true;
        }
    }
    return false;
};
$href = fn($item) => !empty($item['url']) ? url($item['url']) : '#';
$caret = '<svg class="car" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>';
$chev = '<svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>';
$logoHeight = (int) ($site->logo_height ?: 44);
@endphp

<style>
    .sx-wrap {
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .sx-announce {
        background: var(--accent, #FF5722);
        color: #fff;
        text-align: center;
        font: 600 13.5px Inter, sans-serif;
        padding: 9px 16px;
    }

    .sx-announce a {
        color: #fff;
        text-decoration: underline;
    }

    .sx-topbar {
        background: var(--secondary, #134E4A);
        color: #CFE6E2;
        font: 13px Inter, sans-serif;
    }

    .sx-topbar .sx-wrap {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding-top: 7px;
        padding-bottom: 7px;
        flex-wrap: wrap;
    }

    .sx-topbar a {
        color: #fff;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .sx-topbar span+span,
    .sx-topbar a+a {
        margin-left: 18px;
    }

    .sx-topbar a svg {
        width: 15px;
        height: 15px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .sx-header {
        background: #fff;
        border-bottom: 1px solid var(--border, #D6E3E0);
        position: sticky;
        top: 0;
        z-index: 50;
    }

    /* Logo left | search in the middle | actions right */
    .sx-main {
        display: grid;
        grid-template-columns: 1fr minmax(0, 720px) 1fr;
        align-items: center;
        gap: 28px;
        padding: 14px 24px;
        max-width: 1440px;
        margin: 0 auto;
    }

    .sx-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        justify-self: start;
    }

    .sx-brand img {
        width: auto;
        display: block;
    }

    .sx-brand b {
        font: 800 22px 'Plus Jakarta Sans', sans-serif;
        color: var(--primary, #0F766E);
        letter-spacing: -.3px;
    }

    .sx-search {
        display: flex;
        width: 100%;
        border: 1.5px solid var(--border, #D6E3E0);
        border-radius: 99px;
        overflow: hidden;
        background: #F7FAF9;
        transition: border-color .15s, box-shadow .15s;
    }

    .sx-search:focus-within {
        border-color: var(--primary, #0F766E);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary, #0F766E) 15%, transparent);
        background: #fff;
    }

    .sx-search input {
        flex: 1;
        border: 0;
        background: transparent;
        padding: 11px 20px;
        font: 15px Inter, sans-serif;
        outline: none;
        min-width: 0;
    }

    .sx-search button {
        border: 0;
        background: var(--primary, #0F766E);
        color: #fff;
        padding: 0 22px;
        cursor: pointer;
        display: grid;
        place-items: center;
    }

    .sx-search svg,
    .sx-act svg,
    .sx-burger svg {
        width: 20px;
        height: 20px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.9;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .sx-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-self: end;
    }

    .sx-act {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 99px;
        color: var(--text, #1F2937);
        font: 600 14px Inter, sans-serif;
        text-decoration: none;
        position: relative;
    }

    .sx-act:hover {
        background: #EEF5F3;
        color: var(--primary, #0F766E);
    }

    .sx-act.solid {
        background: var(--primary, #0F766E);
        color: #fff;
    }

    .sx-act.solid:hover {
        background: var(--secondary, #134E4A);
        color: #fff;
    }

    /* profile photo in the account button */
    .sx-av {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        flex-shrink: 0;
        border: 1.5px solid var(--border, #D6E3E0);
    }

    .sx-badge {
        position: absolute;
        top: 0;
        right: 2px;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
        background: var(--accent, #FF5722);
        color: #fff;
        font: 700 11px Inter, sans-serif;
        display: grid;
        place-items: center;
        padding: 0 5px;
    }

    .sx-burger {
        display: none;
        border: 1px solid var(--border, #D6E3E0);
        background: #fff;
        border-radius: 8px;
        width: 42px;
        height: 42px;
        place-items: center;
        cursor: pointer;
        color: var(--text, #1F2937);
    }

    .sx-badge[hidden] {
        display: none;
    }
        /* Language switch */
    .sx-lang {
        display: flex;
        border: 1.5px solid var(--border, #D6E3E0);
        border-radius: 99px;
        overflow: hidden;
        font: 600 12.5px Inter, sans-serif;
        flex-shrink: 0;
    }

    .sx-lang a {
        padding: 6px 11px;
        color: var(--muted, #6B7280);
        text-decoration: none;
    }

    .sx-lang a.on {
        background: var(--primary, #0F766E);
        color: #fff;
    }

    @media (max-width: 900px) {
        .sx-lang a {
            padding: 6px 8px;
        }
    }

    /* Nested menu */
    .sx-nav {
        border-top: 1px solid #EEF2F1;
    }

    .sx-nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sx-menu {
        display: flex;
        gap: 4px;
    }

    .sx-menu li {
        position: relative;
    }

    .sx-menu a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: var(--text, #1F2937);
        text-decoration: none;
        font: 600 14.5px Inter, sans-serif;
    }

    .sx-menu .car {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .sx-menu>li>a {
        padding: 12px 16px;
        border-bottom: 3px solid transparent;
        justify-content: flex-start;
    }

    .sx-menu>li:hover>a,
    .sx-menu>li:focus-within>a {
        color: var(--primary, #0F766E);
    }

    .sx-menu>li>a.on {
        color: var(--primary, #0F766E);
    }

    .sx-menu .sub {
        display: none;
        position: absolute;
        left: 0;
        top: 100%;
        min-width: 240px;
        background: #fff;
        border: 1px solid var(--border, #D6E3E0);
        border-radius: 8px;
        box-shadow: 0 14px 30px rgba(15, 40, 36, .14);
        padding: 6px;
        z-index: 60;
    }

    .sx-menu li:hover>.sub,
    .sx-menu li:focus-within>.sub {
        display: block;
    }

    .sx-menu .sub a {
        padding: 10px 14px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 14px;
    }

    .sx-menu .sub a:hover,
    .sx-menu .sub a.on {
        background: #EEF5F3;
        color: var(--primary, #0F766E);
    }

    .sx-menu .sub .car {
        transform: rotate(-90deg);
    }

    .sx-menu .sub .sub {
        left: 100%;
        top: -7px;
    }

    .sx-menu>li:last-child>.sub {
        left: auto;
        right: 0;
    }

    .sx-menu li.flip>.sub {
        left: auto;
        right: 100%;
    }

    .sx-menu li.flip>a .car {
        transform: rotate(90deg);
    }

    /* mobile-only pieces, hidden on desktop */
    .sx-bottom,
    .sx-ovl,
    .sx-nav-head,
    .sx-tg {
        display: none;
    }

    @media (max-width: 900px) {
        body {
            padding-bottom: 76px;
        }

        html.sx-lock {
            overflow: hidden;
        }

        .sx-header {
            z-index: 80;
        }

        /* ---------- Top bar: logo | cart | hamburger, search below ---------- */
        .sx-main {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px 8px;
            padding: 10px 16px 12px;
        }

        .sx-brand {
            order: 1;
            margin-right: auto;
        }

        .sx-actions {
            order: 2;
            margin-left: 0;
        }

        .sx-act.hide-m {
            display: none;
        }

        .sx-act span.t {
            display: none;
        }

        .sx-act.cart {
            width: 36px;
            height: 36px;
            padding: 0;
            justify-content: center;
            border: 1.5px solid var(--border, #D6E3E0);
        }

        .sx-act.cart svg,
        .sx-burger svg {
            width: 24px;
            height: 24px;
        }

        .sx-act.cart .sx-badge {
            top: -6px;
            right: -6px;
            min-width: 16px;
            height: 16px;
            font-size: 10px;
            padding: 0 4px;
        }

        .sx-burger {
            display: grid;
            order: 3;
            width: 36px;
            height: 36px;
            border-radius: 6px;
        }

        .sx-search {
            order: 4;
            flex-basis: 100%;
            max-width: none;
        }

        .sx-topbar {
            display: none;
        }

        /* ---------- Slide-in menu panel ---------- */
        .sx-ovl {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 1;
            background: rgba(15, 40, 36, .5);
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s, visibility .25s;
        }

        .sx-ovl.open {
            opacity: 1;
            visibility: visible;
        }

        .sx-nav {
            display: block;
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            z-index: 2;
            width: min(88vw, 380px);
            background: #fff;
            border-top: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            transform: translateX(100%);
            visibility: hidden;
            transition: transform .28s ease, visibility .28s;
        }

        .sx-nav.open {
            transform: none;
            visibility: visible;
        }

        .sx-nav-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 3;
            height: 64px;
            padding: 0 16px;
            background: var(--primary, #0F766E);
            color: #fff;
            font: 600 19px 'Plus Jakarta Sans', sans-serif;
        }

        .sx-nav-close {
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .sx-nav-close svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
            stroke-linecap: round;
        }

        .sx-nav .sx-wrap {
            padding: 0;
        }

        .sx-menu {
            flex-direction: column;
            gap: 0;
            padding: 0 0 90px;
        }

        .sx-menu li {
            position: static;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
        }

        .sx-menu a {
            flex: 1;
            min-width: 0;
            padding: 15px 16px;
            font: 500 16px Inter, sans-serif;
            color: var(--text, #1F2937);
        }

        .sx-menu>li>a {
            border-bottom: 0;
            padding: 15px 16px;
            justify-content: flex-start;
        }

        .sx-menu>li {
            border-bottom: 1px solid #F0F4F3;
        }

        .sx-menu a.on,
        .sx-menu>li>a.on {
            color: var(--primary, #0F766E);
        }

        .sx-menu .car,
        .sx-menu .sub .car {
            display: none;
        }

        /* arrow button: right when closed, down when open */
        .sx-tg {
            display: grid;
            place-items: center;
            width: 54px;
            border: 0;
            background: none;
            color: var(--text, #1F2937);
            cursor: pointer;
        }

        .sx-tg svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .2s;
        }

        .sx-menu li.open>.sx-tg svg {
            transform: rotate(90deg);
        }

        .sx-menu>li.open>a,
        .sx-menu>li.open>.sx-tg {
            background: #fff;
        }

        /* children / grandchildren: collapsed until opened */
        .sx-menu .sub,
        .sx-menu .sub .sub {
            display: none;
            position: static;
            flex-basis: 100%;
            min-width: 0;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            background: #FAFAFA;
        }

        .sx-menu li:hover>.sub,
        .sx-menu li:focus-within>.sub {
            display: none;
        }

        .sx-menu li.open>.sub {
            display: block;
        }

        .sx-menu .sub .sub {
            background: #F4F7F6;
        }

        .sx-menu .sub li {
            border-top: 1px solid #F0F4F3;
        }

        .sx-menu .sub a {
            padding: 13px 16px 13px 28px;
            border-radius: 0;
            font-size: 15px;
            font-weight: 400;
        }

        .sx-menu .sub .sub a {
            padding-left: 44px;
            font-size: 14.5px;
            color: var(--muted, #6B7280);
        }

        .sx-menu .sub a:hover,
        .sx-menu .sub a.on {
            background: transparent;
        }

        .sx-menu>li:last-child>.sub {
            left: auto;
            right: auto;
        }

        /* ---------- Bottom bar ---------- */
        .sx-bottom {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 70;
            background: #fff;
            border-top: 1px solid var(--border, #D6E3E0);
            box-shadow: 0 -4px 16px rgba(0, 0, 0, .06);
            padding: 6px 4px calc(6px + env(safe-area-inset-bottom));
        }

        .sx-bottom a,
        .sx-bottom button {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            background: none;
            border: 0;
            padding: 4px 0;
            font: 500 11.5px Inter, sans-serif;
            color: var(--muted, #6B7280);
            text-decoration: none;
            cursor: pointer;
        }

        .sx-bottom svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sx-bottom .on {
            color: #C2410C;
        }

        .sx-bottom .sx-bav {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
        }

        /* middle Offers button: raised round */
        .sx-bottom .sx-boffer {
            color: #C2410C;
            font-weight: 600;
        }

        .sx-bottom .sx-boffer .circ {
            width: 54px;
            height: 54px;
            margin-top: -28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #FF9F1C, #FF5722);
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(255, 87, 34, .35);
            color: #fff;
        }

        .sx-bottom .sx-boffer .circ svg {
            width: 24px;
            height: 24px;
            stroke-width: 2;
        }

        /* toast messages above the bottom bar */
        .od-toast {
            bottom: 90px;
        }
    }
</style>

@if ($site->announcement_enabled && $site->announcement_text)
    <div class="sx-announce">
        @if ($site->announcement_link)
            <a href="{{ $site->announcement_link }}">{{ __($site->announcement_text) }}</a>
        @else
            {{ __($site->announcement_text) }}
        @endif
    </div>
@endif

@if ($site->firstPhone() || $site->email || $site->working_hours)
    <div class="sx-topbar">
        <div class="sx-wrap">
            <div>
                @if ($site->working_hours)<span>{{ __($site->working_hours) }}</span>@endif
            </div>
            <div>
                @if ($site->firstPhone())
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $site->firstPhone()) }}">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        {{ $site->firstPhone() }}
                    </a>
                @endif
                @if ($site->email)
                    <a href="mailto:{{ $site->email }}">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        {{ $site->email }}
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif

<header class="sx-header">
    <div class="sx-main">
        <a href="{{ url('/') }}" class="sx-brand" aria-label="{{ $site->site_name }}">
            @if ($logo)
                <img src="{{ $logo }}" alt="{{ $site->site_name }}" style="height: {{ $logoHeight }}px">
            @else
                <b>{{ $site->site_name }}</b>
            @endif
        </a>

        <form class="sx-search" action="{{ url('/search') }}" method="GET" role="search">
            <input type="search" name="q" value="{{ request('q') }}"
                placeholder="{{ __($site->search_placeholder ?: 'Search for products…') }}" aria-label="Search">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
            </button>
        </form>

        <div class="sx-actions">
            @if ($site->bangla_enabled)
                <div class="sx-lang notranslate" translate="no" role="group" aria-label="Language">
                    <a href="{{ route('lang.switch', ['locale' => 'en']) }}"
                        class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">EN</a>
                    <a href="{{ route('lang.switch', ['locale' => 'bn']) }}"
                        class="{{ app()->getLocale() === 'bn' ? 'on' : '' }}">বাং</a>
                </div>
            @endif

            <a class="sx-act hide-m" href="{{ Route::has('offers.index') ? route('offers.index') : '#' }}"
                aria-label="{{ __('Offers') }}">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="8" width="18" height="4" rx="1" fill="#FF9F1C" stroke="#FF9F1C" />
                    <path d="M5 12v8h14v-8" fill="#FFB84D" stroke="#FF9F1C" />
                    <path d="M12 8v12" stroke="#E36A00" />
                    <path d="M12 8c-1.5-3-5-3.5-5-1.2C7 8 9 8 12 8zM12 8c1.5-3 5-3.5 5-1.2C17 8 15 8 12 8z" fill="none"
                        stroke="#FF9F1C" />
                </svg>
                <span class="t">{{ __('Offers') }}</span>
            </a>

            <a class="sx-act hide-m" href="{{ route('compare.index') }}" data-compare-link aria-label="{{ __('Compare') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M7 7h13" />
                    <path d="M16 3l4 4-4 4" />
                    <path d="M17 17H4" />
                    <path d="M8 13l-4 4 4 4" />
                </svg>
                <span class="t">{{ __('Compare') }}</span>
                <span class="sx-badge" data-compare-count hidden>0</span>
            </a>

            <a class="sx-act cart" href="{{ $cartUrl }}" aria-label="{{ __('Cart') }}">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="20" r="1.5" />
                    <circle cx="18" cy="20" r="1.5" />
                    <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
                </svg>
                <span class="t">{{ __('Cart') }}</span>
                <span class="sx-badge" data-cart-count>{{ $cartCount }}</span>
            </a>

            @if ($customer)
                <a class="sx-act hide-m" href="{{ route('account') }}">
                    @if ($customer->avatar)
                        <img class="sx-av" src="{{ asset('storage/' . $customer->avatar) }}" alt="{{ $customer->name }}">
                    @else
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 21a8 8 0 0 1 16 0" />
                        </svg>
                    @endif
                    <span class="t">{{ \Illuminate\Support\Str::words($customer->name, 1, '') }}</span>
                </a>
            @else
                <a class="sx-act hide-m" href="{{ route('login') }}">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                    <span class="t">{{ __('Login') }}</span>
                </a>
            @endif
        </div>

        @if ($menu->isNotEmpty())
            <button type="button" class="sx-burger" aria-label="Menu" onclick="sxMenu()">
                <svg viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        @endif
    </div>

    @if ($menu->isNotEmpty())
        <div class="sx-ovl" id="sx-ovl" onclick="sxMenu(false)"></div>

        <nav class="sx-nav" id="sx-nav">
            <div class="sx-nav-head">
                <span>{{ __('Menu Item') }}</span>
                <button type="button" class="sx-nav-close" aria-label="Close menu" onclick="sxMenu(false)">
                    <svg viewBox="0 0 24 24">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <div class="sx-wrap">
                <ul class="sx-menu">
                    @foreach ($menu as $item)
                        <li class="{{ !empty($item['children']) ? 'has-sub' : '' }}">
                            <a href="{{ $href($item) }}" class="{{ $isOn($item) ? 'on' : '' }}" @if (empty($item['url']))
                            onclick="return false" @endif>
                                {{ __($item['label']) }}
                                @if (!empty($item['children'])) {!! $caret !!} @endif
                            </a>

                            @if (!empty($item['children']))
                                <button type="button" class="sx-tg" aria-label="Open {{ __($item['label']) }}"
                                    onclick="sxToggle(this.parentElement)">{!! $chev !!}</button>

                                <ul class="sub">
                                    @foreach ($item['children'] as $child)
                                        <li class="{{ !empty($child['children']) ? 'has-sub' : '' }}">
                                            <a href="{{ $href($child) }}" class="{{ $isOn($child) ? 'on' : '' }}" @if (empty($child['url'])) onclick="return false" @endif>
                                                {{ __($child['label']) }}
                                                @if (!empty($child['children'])) {!! $caret !!} @endif
                                            </a>

                                            @if (!empty($child['children']))
                                                <button type="button" class="sx-tg" aria-label="Open {{ __($child['label']) }}"
                                                    onclick="sxToggle(this.parentElement)">{!! $chev !!}</button>

                                                <ul class="sub">
                                                    @foreach ($child['children'] as $grand)
                                                        <li>
                                                            <a href="{{ $href($grand) }}" class="{{ $isOn($grand) ? 'on' : '' }}" @if (empty($grand['url'])) onclick="return false" @endif>
                                                                {{ __($grand['label']) }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    @endif
</header>

<nav class="sx-bottom" aria-label="Quick navigation">
    <a href="{{ url('/') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">
        <svg viewBox="0 0 24 24">
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z" />
        </svg>
        <span>{{ __('Home') }}</span>
    </a>

    <button type="button" onclick="sxMenu()">
        <svg viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
        </svg>
        <span>{{ __('Category') }}</span>
    </button>

    <a href="{{ Route::has('offers.index') ? route('offers.index') : '#' }}" class="sx-boffer">
        <span class="circ">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="8" width="18" height="4" rx="1" />
                <path d="M5 12v8h14v-8" />
                <path d="M12 8v12" />
                <path d="M12 8c-1.5-3-5-3.5-5-1.2C7 8 9 8 12 8zM12 8c1.5-3 5-3.5 5-1.2C17 8 15 8 12 8z" />
            </svg>
        </span>
        <span>{{ __('Offers') }}</span>
    </a>

    <a href="{{ $customer ? route('account.orders') : route('login') }}"
        class="{{ request()->routeIs('account.orders*') ? 'on' : '' }}">
        <svg viewBox="0 0 24 24">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
            <path d="M3 6h18" />
            <path d="M16 10a4 4 0 0 1-8 0" />
        </svg>
        <span>{{ __('Order') }}</span>
    </a>

    <a href="{{ $customer ? route('account') : route('login') }}"
        class="{{ request()->routeIs('account') || request()->routeIs('login') ? 'on' : '' }}">
        @if ($customer && $customer->avatar)
            <img class="sx-bav" src="{{ asset('storage/' . $customer->avatar) }}" alt="">
        @else
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21a8 8 0 0 1 16 0" />
            </svg>
        @endif
        <span>{{ $customer ? __('Account') : __('Login') }}</span>
    </a>
</nav>

<script>
    // Open sub-sub menus on the right; flip to the left only if they would leave the screen.
    document.querySelectorAll('.sx-menu .sub li').forEach(function (li) {
        var sub = li.querySelector(':scope > .sub');
        if (!sub) return;

        function place() {
            li.classList.remove('flip');
            var r = sub.getBoundingClientRect();
            if (r.right > window.innerWidth - 8) li.classList.add('flip');
        }

        li.addEventListener('mouseenter', place);
        li.addEventListener('focusin', place);
    });

    // Mobile menu panel: open / close
    function sxMenu(force) {
        var n = document.getElementById('sx-nav'), o = document.getElementById('sx-ovl');
        if (!n) return;
        var open = typeof force === 'boolean' ? force : !n.classList.contains('open');
        n.classList.toggle('open', open);
        if (o) o.classList.toggle('open', open);
        document.documentElement.classList.toggle('sx-lock', open);
    }

    // open one row, close its siblings at the same level
    function sxToggle(li) {
        var open = !li.classList.contains('open');
        li.parentElement.querySelectorAll(':scope > li.open').forEach(function (x) { x.classList.remove('open'); });
        li.classList.toggle('open', open);
    }

    // a parent with no link: tapping the title opens it
    document.addEventListener('click', function (e) {
        var a = e.target.closest('.sx-menu a');
        if (!a || window.innerWidth > 900) return;
        var li = a.parentElement;
        if (li.classList.contains('has-sub') && a.getAttribute('href') === '#') {
            e.preventDefault();
            sxToggle(li);
        }
    });

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') sxMenu(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 900) sxMenu(false); });
</script>
<script>
    // Compare: the selection (up to 2 product ids) is saved in the browser.
    (function () {
        var KEY = 'sx_compare', MAX = 2, BASE = @json(route('compare.index'));

        function read() {
            try {
                var a = JSON.parse(localStorage.getItem(KEY) || '[]');
                return Array.isArray(a) ? a.map(Number).filter(Boolean).slice(0, MAX) : [];
            } catch (e) { return []; }
        }

        function url(ids) { return BASE + (ids.length ? '?ids=' + ids.join(',') : ''); }

        function paint() {
            var ids = read();
            document.querySelectorAll('[data-compare-count]').forEach(function (el) {
                el.textContent = ids.length;
                el.hidden = !ids.length;
            });
            document.querySelectorAll('[data-compare-link]').forEach(function (a) { a.href = url(ids); });
        }

        function write(ids) {
            try { localStorage.setItem(KEY, JSON.stringify(ids)); } catch (e) { }
            paint();
        }

        window.sxCompare = {
            ids: read,
            has: function (id) { return read().indexOf(Number(id)) > -1; },
            url: function () { return url(read()); },
            // returns: 'added' (1 selected) | 'ready' (2 selected) | 'exists' | 'full'
            add: function (id) {
                var ids = read();
                id = Number(id);
                if (ids.indexOf(id) > -1) return 'exists';
                if (ids.length >= MAX) return 'full';
                ids.push(id);
                write(ids);
                return ids.length >= MAX ? 'ready' : 'added';
            },
            // replace the whole selection (used by the compare page)
            set: function (ids) {
                write(ids.map(Number).filter(Boolean).slice(0, MAX));
            },
            remove: function (id) {
                write(read().filter(function (x) { return x !== Number(id); }));
            }
        };

        paint();
        window.addEventListener('storage', paint);
    })();
</script>
