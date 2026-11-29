@extends('layouts.store')

@section('title', 'Checkout — ' . \App\Models\SiteSetting::current()->site_name)

@push('styles')
    <style>
        .co-wrap {
            padding: 22px 0 40px;
        }

        .co-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 480px;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
        }

        /* ---------- left ---------- */
        .co-main {
            padding: 22px 26px 30px;
            min-width: 0;
        }

        .co-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            font: 800 28px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .co-title svg {
            width: 38px;
            height: 38px;
            stroke: var(--primary);
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .co-modes {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 26px;
        }

        .co-mode {
            display: flex;
            align-items: center;
            gap: 16px;
            text-align: left;
            background: #E4EFEC;
            border: 2px solid transparent;
            border-radius: 8px;
            padding: 20px;
            cursor: pointer;
            width: 100%;
        }

        .co-mode.active {
            border-color: var(--primary);
        }

        .co-mode .ic {
            flex: 0 0 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: grid;
            place-items: center;
        }

        .co-mode .ic svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .co-mode .tx {
            flex: 1;
            font: 400 16px Inter, sans-serif;
            color: var(--text);
            line-height: 1.4;
        }

        .co-mode .tx b {
            display: block;
            font: 700 19px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .co-mode .ck {
            flex: 0 0 30px;
            height: 30px;
            border-radius: 50%;
            background: #B0B6B3;
            color: #fff;
            display: grid;
            place-items: center;
        }

        .co-mode.active .ck {
            background: var(--primary);
        }

        .co-mode .ck svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .co-h {
            margin: 0 0 16px;
            font: 800 24px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .co-h.sp {
            margin-top: 34px;
        }

        .co-addr {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 18px 18px 18px 20px;
            margin-bottom: 16px;
            cursor: pointer;
        }

        .co-addr:hover {
            border-color: color-mix(in srgb, var(--primary) 40%, var(--border));
        }

        .co-addr.selected {
            border-color: var(--primary);
        }

        .co-radio {
            flex: 0 0 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .18);
            display: grid;
            place-items: center;
            margin-top: 2px;
        }

        .co-radio::after {
            content: '';
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #8A8D8C;
        }

        .co-addr.selected .co-radio::after {
            background: var(--primary);
        }

        .co-ainfo {
            flex: 1;
            min-width: 0;
        }

        .co-ainfo b {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px 8px;
            font: 700 18px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .co-ainfo b em {
            font: 600 11.5px Inter, sans-serif;
            font-style: normal;
            background: #E4EFEC;
            color: var(--primary);
            border-radius: 99px;
            padding: 2px 9px;
            text-transform: capitalize;
        }

        .co-ainfo p {
            margin: 6px 0 0;
            font: 400 15.5px/1.5 Inter, sans-serif;
            color: var(--text);
        }

        .co-ainfo span {
            display: block;
            margin-top: 2px;
            font: 400 15.5px Inter, sans-serif;
            color: var(--text);
        }

        .co-aact {
            display: flex;
            gap: 10px;
        }

        .co-aact button {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 0;
            display: grid;
            place-items: center;
            cursor: pointer;
            padding: 0;
            background: #F0F1F2;
            color: #111;
        }

        .co-aact button.del {
            background: #FDE8E8;
            color: #DC2626;
        }

        .co-aact button:hover {
            filter: brightness(.94);
        }

        .co-aact svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .co-none {
            padding: 22px;
            text-align: center;
            color: var(--muted);
            border: 1px dashed var(--border);
            border-radius: 10px;
        }

        /* delivery */
        .co-del {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 10px 4px;
            cursor: pointer;
        }

        .co-del input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .co-del input:checked+.co-radio::after {
            background: var(--primary);
        }

        .co-del .nm {
            flex: 0 1 460px;
            font: 400 17px/1.5 Inter, sans-serif;
            color: var(--text);
        }

        .co-del b {
            margin-left: 10px;
            font: 700 18px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
            white-space: nowrap;
        }

        .co-note {
            margin-top: 30px;
        }

        .co-note label {
            display: block;
            margin-bottom: 10px;
            font: 600 16px Inter, sans-serif;
            color: var(--text);
        }

        .co-note textarea {
            width: 100%;
            min-height: 84px;
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 14px 16px;
            font: 400 17px Inter, sans-serif;
            color: var(--text);
            resize: vertical;
        }

        .co-note textarea:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        /* form */
        .co-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 28px;
        }

        .co-field {
            min-width: 0;
        }

        .co-field label {
            display: block;
            margin-bottom: 8px;
            font: 600 15px Inter, sans-serif;
            color: var(--text);
        }

        .co-field label i {
            color: #DC2626;
            font-style: normal;
        }

        .co-field input,
        .co-field select {
            width: 100%;
            height: 62px;
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 0 18px;
            font: 400 17px Inter, sans-serif;
            color: var(--text);
            background: #fff;
        }

        .co-field select {
            appearance: auto;
        }

        .co-field input:focus,
        .co-field select:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .co-field input.err,
        .co-field select.err {
            border-color: #DC2626;
        }

        .co-pills {
            grid-column: 1 / -1;
            display: flex;
            gap: 14px;
        }

        .co-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 0;
            border-radius: 99px;
            padding: 12px 24px;
            font: 600 17px Inter, sans-serif;
            cursor: pointer;
            background: #E9EEED;
            color: var(--text);
        }

        .co-pill.active {
            background: var(--primary);
            color: #fff;
        }

        .co-pill svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .co-btns {
            grid-column: 1 / -1;
            display: flex;
            gap: 18px;
            margin-top: 6px;
        }

        .co-btns button {
            border: 0;
            border-radius: 4px;
            height: 72px;
            padding: 0 38px;
            color: #fff;
            font: 700 24px 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
        }

        .co-cancel {
            background: #D32020;
        }

        .co-save {
            background: var(--primary);
        }

        .co-save:hover {
            background: var(--secondary);
        }

        .co-btns button[disabled] {
            opacity: .6;
            cursor: wait;
        }

        /* ---------- right ---------- */
        .co-side {
            background: #F3F4F6;
            padding: 26px 26px 28px;
            min-width: 0;
        }

        .co-side h2 {
            margin: 0 0 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            font: 800 28px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .co-side h3 {
            margin: 18px 0 12px;
            font: 600 20px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .co-side p.hint {
            margin: 0 0 12px;
            font-size: 16px;
            color: var(--text);
        }

        .co-apply {
            display: flex;
            gap: 12px;
        }

        .co-apply input {
            flex: 1;
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0 16px;
            height: 56px;
            font: 400 16px Inter, sans-serif;
            background: #fff;
        }

        .co-apply input:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .co-apply button {
            min-width: 120px;
            height: 56px;
            border: 0;
            border-radius: 6px;
            background: var(--primary);
            color: #fff;
            font: 600 16px Inter, sans-serif;
            cursor: pointer;
        }

        .co-apply button:hover {
            background: var(--secondary);
        }

        .co-items {
            margin-top: 22px;
            background: #D9DBDD;
            border-radius: 4px;
        }

        .co-items>button {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 0;
            background: transparent;
            padding: 16px 14px;
            font: 500 18px Inter, sans-serif;
            color: var(--text);
            cursor: pointer;
        }

        .co-items>button svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .15s;
            vertical-align: -2px;
        }

        .co-items.open>button svg {
            transform: rotate(90deg);
        }

        .co-ilist {
            display: none;
            padding: 4px 14px 14px;
        }

        .co-items.open .co-ilist {
            display: block;
        }

        .co-it {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 10px 0;
            border-top: 1px solid #C5C8CA;
        }

        .co-it img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            background: #fff;
            border-radius: 6px;
            flex: 0 0 52px;
        }

        .co-it div {
            flex: 1;
            min-width: 0;
            font: 500 14.5px/1.4 Inter, sans-serif;
            color: var(--text);
        }

        .co-it small {
            display: block;
            color: var(--muted);
            font-size: 13px;
        }

        .co-it b {
            font: 700 15px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
            white-space: nowrap;
        }

        .co-sums {
            margin-top: 18px;
        }

        .co-sums div {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 10px;
            padding: 9px 0;
            font: 500 19px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .co-sums div b {
            font-weight: 500;
        }

        .co-sums .green b {
            color: var(--primary);
        }

        .co-sums .total {
            margin-top: 8px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            font-weight: 700;
        }

        .co-sums .total b {
            font-weight: 700;
            color: var(--primary);
        }

        .co-terms {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-top: 18px;
            font: 400 14.5px/1.6 Inter, sans-serif;
            color: #4B5563;
        }

        .co-terms input {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            accent-color: var(--primary);
            flex: 0 0 auto;
        }

        .co-terms a {
            color: var(--primary);
            text-decoration: underline;
        }

        .co-pay {
            margin-top: 20px;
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

        .co-pay:hover {
            background: var(--secondary);
        }

        .co-pay[disabled] {
            opacity: .6;
            cursor: not-allowed;
        }

        .co-agree {
            margin: 18px 0 0;
            text-align: center;
            font: 400 14px/1.5 Inter, sans-serif;
            color: var(--text);
        }

        .co-toast {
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

        .co-toast.show {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        @media (max-width: 1100px) {
            .co-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ---------- Mobile ---------- */
        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .co-wrap {
                padding: 12px 0 24px;
            }

            .co-main {
                padding: 16px 14px 20px;
            }

            .co-title {
                gap: 8px;
                margin: 0 0 14px;
                padding-bottom: 12px;
                font-size: 20px;
            }

            .co-title svg {
                width: 28px;
                height: 28px;
            }

            /* address mode switch */
            .co-modes {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 18px;
            }

            .co-mode {
                gap: 12px;
                padding: 10px 12px;
                border-width: 1.5px;
            }

            .co-mode .ic {
                flex: 0 0 36px;
                height: 36px;
            }

            .co-mode .ic svg {
                width: 18px;
                height: 18px;
            }

            .co-mode .tx {
                font-size: 13px;
                line-height: 1.3;
            }

            .co-mode .tx b {
                display: inline;
                font-size: 15px;
            }

            .co-mode .ck {
                flex: 0 0 24px;
                height: 24px;
            }

            .co-mode .ck svg {
                width: 13px;
                height: 13px;
            }

            .co-h {
                margin: 0 0 12px;
                font-size: 18px;
            }

            .co-h.sp {
                margin-top: 24px;
            }

            /* saved address card: radio + details, buttons below */
            .co-addr {
                display: grid;
                grid-template-columns: 26px minmax(0, 1fr);
                gap: 8px 12px;
                padding: 14px;
                margin-bottom: 12px;
            }

            .co-radio {
                flex: none;
                width: 26px;
                height: 26px;
                margin-top: 0;
            }

            .co-radio::after {
                width: 16px;
                height: 16px;
            }

            .co-ainfo b {
                font-size: 15px;
                gap: 4px 6px;
            }

            .co-ainfo b em {
                font-size: 10.5px;
                padding: 2px 8px;
            }

            .co-ainfo p {
                margin-top: 4px;
                font-size: 13.5px;
                line-height: 1.5;
            }

            .co-ainfo span {
                font-size: 13.5px;
            }

            .co-aact {
                grid-column: 2;
                gap: 8px;
                padding-top: 10px;
                border-top: 1px dashed var(--border);
            }

            .co-aact button {
                width: 32px;
                height: 32px;
            }

            .co-aact svg {
                width: 15px;
                height: 15px;
            }

            .co-none {
                padding: 16px;
                font-size: 14px;
            }

            /* delivery */
            .co-del {
                gap: 12px;
                padding: 8px 0;
                align-items: flex-start;
            }

            .co-del .co-radio {
                margin-top: 0;
            }

            .co-del .nm {
                flex: 1;
                min-width: 0;
                font-size: 14px;
                line-height: 1.45;
            }

            .co-del b {
                margin-left: 0;
                font-size: 15px;
            }

            .co-note {
                margin-top: 20px;
            }

            .co-note label {
                font-size: 14px;
                margin-bottom: 8px;
            }

            .co-note textarea {
                min-height: 76px;
                padding: 12px;
                font-size: 14.5px;
            }

            /* address form */
            .co-form {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .co-field label {
                font-size: 14px;
                font-weight: 600;
                margin-bottom: 6px;
                color: #111;
            }

            .co-field input,
            .co-field select {
                height: 50px;
                padding: 0 14px;
                font-size: 15px;
                border-radius: 8px;
            }

            .co-field input::placeholder {
                color: #9CA3AF;
            }

            /* label chips: Home / Office / Partner / Other */
            .co-pills {
                gap: 10px;
                flex-wrap: wrap;
                margin-top: 2px;
            }

            .co-pill {
                padding: 10px 20px;
                font-size: 14px;
                font-weight: 600;
                background: var(--bg);
                border: 1px solid var(--border);
                color: #111;
            }

            .co-pill svg {
                display: none;
            }

            .co-pill.active {
                background: var(--primary);
                border-color: var(--primary);
                color: #fff;
            }

            /* Cancel + Save side by side */
            .co-btns {
                flex-direction: row;
                gap: 12px;
                margin-top: 8px;
            }

            .co-btns button {
                flex: 1 1 0;
                height: 50px;
                padding: 0 12px;
                font: 600 16px 'Plus Jakarta Sans', sans-serif;
                border-radius: 8px;
            }

            .co-cancel {
                background: #fff;
                color: var(--text);
                border: 1px solid var(--border);
            }

            /* summary */
            .co-side {
                padding: 18px 14px 22px;
            }

            .co-side h2 {
                margin: 0 0 12px;
                padding-bottom: 12px;
                font-size: 20px;
            }

            .co-side h3 {
                margin: 14px 0 8px;
                font-size: 16px;
            }

            .co-side p.hint {
                margin: 0 0 8px;
                font-size: 14px;
            }

            .co-apply {
                gap: 8px;
            }

            .co-apply input {
                height: 46px;
                padding: 0 12px;
                font-size: 14.5px;
            }

            .co-apply button {
                min-width: 88px;
                height: 46px;
                font-size: 15px;
            }

            .co-items {
                margin-top: 16px;
            }

            .co-items>button {
                padding: 12px;
                font-size: 14px;
            }

            .co-items>button svg {
                width: 14px;
                height: 14px;
            }

            .co-ilist {
                padding: 2px 12px 12px;
            }

            .co-it {
                gap: 10px;
            }

            .co-it img {
                width: 44px;
                height: 44px;
                flex-basis: 44px;
            }

            .co-it div {
                font-size: 13px;
            }

            .co-it small {
                font-size: 12px;
            }

            .co-it b {
                font-size: 13.5px;
            }

            .co-sums {
                margin-top: 14px;
            }

            .co-sums div {
                padding: 6px 0;
                font-size: 15px;
            }

            .co-sums .total {
                margin-top: 6px;
                padding-top: 12px;
            }

            .co-pay {
                margin-top: 16px;
                height: 52px;
                font-size: 18px;
            }

            .co-toast {
                bottom: 90px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $money = fn($n) => '৳' . number_format($n);
        $hasAddresses = count($addresses) > 0;
        $firstOption = $deliveryOptions[0] ?? null;
        $shipNow = $firstOption['charge'] ?? null;
    @endphp

    <div class="co-wrap">
        <div class="co-grid">

            {{-- ============ Left ============ --}}
            <div class="co-main">
                <h1 class="co-title">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="20" r="1.6" />
                        <circle cx="18" cy="20" r="1.6" />
                        <path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6" />
                        <path d="m10 10.5 2 2 4-4" />
                    </svg>
                    Checkout
                </h1>

                <div class="co-modes">
                    <button type="button" class="co-mode" id="co-m-list">
                        <span class="ic"><svg viewBox="0 0 24 24">
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg></span>
                        <span class="tx">Select from <b>Favourite address</b></span>
                        <span class="ck"><svg viewBox="0 0 24 24">
                                <path d="M5 12l5 5L20 7" />
                            </svg></span>
                    </button>
                    <button type="button" class="co-mode" id="co-m-new">
                        <span class="ic"><svg viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14" />
                            </svg></span>
                        <span class="tx">Save a <b>New address</b></span>
                        <span class="ck"><svg viewBox="0 0 24 24">
                                <path d="M5 12l5 5L20 7" />
                            </svg></span>
                    </button>
                </div>

                {{-- Saved addresses + delivery + instructions --}}
                <section id="co-list">
                    <h2 class="co-h">Shipping Information</h2>

                    @forelse ($addresses as $a)
                        <div class="co-addr {{ $a['id'] === $selected ? 'selected' : '' }}" data-id="{{ $a['id'] }}">
                            <span class="co-radio"></span>

                            <div class="co-ainfo">
                                <b>{{ $a['name'] }} <em>{{ $a['label'] }}</em></b>
                                <p>{{ $a['full'] }}</p>
                                <span>{{ $a['phone'] }}</span>
                            </div>

                            <div class="co-aact">
                                <button type="button" class="del js-del" aria-label="Delete address">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4h8v2" />
                                        <path d="M19 6l-1 14H6L5 6" />
                                        <path d="M10 11v6M14 11v6" />
                                    </svg>
                                </button>
                                <button type="button" class="js-edit" aria-label="Edit address" data-address='@json($a)'>
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 20h9" />
                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="co-none">You have no saved address yet. Add one to continue.</div>
                    @endforelse

                    @if ($hasAddresses)
                        <h2 class="co-h sp">Delivery Method</h2>

                        @forelse ($deliveryOptions as $i => $opt)
                            <label class="co-del">
                                <input type="radio" name="delivery" value="{{ $opt['id'] }}" data-charge="{{ $opt['charge'] }}"
                                    @checked($i === 0)>
                                <span class="co-radio"></span>
                                <span class="nm">{{ $opt['name'] }}</span>
                                <b>{{ $money($opt['charge']) }}</b>
                            </label>
                        @empty
                            <div class="co-none">No delivery method is available for the selected address and the products in your
                                cart. Please choose another address.</div>
                        @endforelse

                        <div class="co-note">
                            <label for="co-note">Additional Instructions (Optional)</label>
                            <textarea id="co-note" maxlength="500"
                                placeholder="Enter any additional instructions for your order"></textarea>
                        </div>
                    @endif
                </section>

                {{-- Address form --}}
                <section id="co-new" hidden>
                    <h2 class="co-h" id="co-form-title">Save a new address</h2>

                    <form class="co-form" id="co-form" novalidate>
                        <input type="hidden" id="f-id" value="">

                        <div class="co-field">
                            <label for="f-name">Full Name <i>*</i></label>
                            <input type="text" id="f-name" placeholder="Enter full name" value="{{ $customer->name }}">
                        </div>
                        <div class="co-field">
                            <label for="f-phone">Mobile Number <i>*</i></label>
                            <input type="text" id="f-phone" inputmode="numeric" placeholder="Enter your phone number"
                                value="{{ $customer->phone }}">
                        </div>

                        <div class="co-field">
                            <label for="f-address">Street Address <i>*</i></label>
                            <input type="text" id="f-address" placeholder="Enter your address">
                        </div>
                        <div class="co-field">
                            <label for="f-division">Division <i>*</i></label>
                            <select id="f-division">
                                <option value="">Select division</option>
                                @foreach ($divisions as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="co-field">
                            <label for="f-city">City <i>*</i></label>
                            <select id="f-city" disabled>
                                <option value="">Select city</option>
                            </select>
                        </div>
                        <div class="co-field">
                            <label for="f-area">Area <i>*</i></label>
                            <select id="f-area" disabled>
                                <option value="">Select area</option>
                            </select>
                        </div>

                        <div class="co-pills">
                            <button type="button" class="co-pill active" data-label="home">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 11 12 3l9 8" />
                                    <path d="M5 10v10h5v-6h4v6h5V10" />
                                </svg> Home
                            </button>
                            <button type="button" class="co-pill" data-label="office">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="7" width="18" height="13" rx="2" />
                                    <path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
                                </svg> Office
                            </button>
                            <button type="button" class="co-pill" data-label="partner">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21.5l8.8-8.8a5 5 0 0 0 0-7.1z" />
                                </svg> Partner
                            </button>
                            <button type="button" class="co-pill" data-label="other">
                                <svg viewBox="0 0 24 24">
                                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg> Other
                            </button>
                        </div>

                        <div class="co-btns">
                            <button type="button" class="co-cancel" id="co-cancel">Cancel</button>
                            <button type="submit" class="co-save" id="co-save">Save Address</button>
                        </div>
                    </form>
                </section>
            </div>

            {{-- ============ Right: order summary ============ --}}
            <aside class="co-side">
                <h2>Order Summary</h2>

                @php $coupon = app(\App\Services\CouponService::class)->applied($lines); @endphp
                <h3>Apply discount code</h3>
                <div class="co-apply">
                    <input type="text" id="co-coupon" placeholder="Enter discount code" value="{{ $coupon['code'] ?? '' }}"
                        @readonly($coupon)>
                    <button type="button" id="co-coupon-btn">{{ $coupon ? 'Remove' : 'Apply' }}</button>
                </div>
                @if ($coupon)
                    <p class="hint" style="margin:10px 0 0;color:var(--primary)">
                        {{ $coupon['code'] }} applied (−{{ $money($totals['coupon_discount']) }}).
                    </p>
                @endif

                <h3>Use reward points</h3>
                <p class="hint">You have {{ number_format((int) $customer->points) }} club points available.</p>
                <div class="co-apply">
                    <input type="text" inputmode="numeric" placeholder="Enter reward amount" id="co-points"
                        value="{{ $totals['points_used'] ?: '' }}">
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
                        <span>Details <svg viewBox="0 0 24 24">
                                <path d="m9 6 6 6-6 6" />
                            </svg></span>
                    </button>
                    <div class="co-ilist">
                        @foreach ($lines as $line)
                            <div class="co-it">
                                @if ($line['image'])<img src="{{ $line['image'] }}" alt="">@endif
                                <div>
                                    {{ $line['name'] }}
                                    <small>
                                        Qty {{ $line['quantity'] }} × {{ $money($line['price']) }}
                                        @if ($line['install_total'] > 0) · Installation {{ $money($line['install_total']) }}
                                        @endif
                                    </small>
                                </div>
                                <b>{{ $money($line['subtotal']) }}</b>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="co-sums">
                    <div class="green"><span>Subtotal ({{ $totals['items'] }}):</span>
                        <b>{{ $money($totals['subtotal']) }}</b>
                    </div>
                    <div><span>Discount:</span> <b>{{ $money($totals['discount']) }}</b></div>
                    <div><span>Points Discount:</span> <b>{{ $money($totals['points']) }}</b></div>
                    @if ($totals['installation'] > 0)
                        <div><span>Installation:</span> <b>{{ $money($totals['installation']) }}</b></div>
                    @endif
                    <div><span>Shipping:</span> <b
                            id="co-ship">{{ $shipNow !== null ? $money($shipNow) : 'will be added' }}</b></div>
                    <div class="total"><span>Total:</span> <b
                            id="co-total">{{ $money($totals['total'] + ($shipNow ?? 0)) }}</b></div>
                </div>

                <button type="button" class="co-pay" id="co-pay" @disabled(!$hasAddresses || !$firstOption)>Proceed to
                    Pay</button>
            </aside>
        </div>
    </div>

    <div class="co-toast" id="co-toast"></div>

    @php
        $trkItems = collect($lines)->map(fn($l) => [
            'id' => $l['product_id'],
            'name' => $l['name'],
            'price' => $l['price'],
             'qty' => $l['quantity'],
            'brand' => collect([$l['brand'] ?? '', filled($l['sold_by'] ?? '') ? 'Sold by: ' . $l['sold_by'] : ''])->filter()->implode(' | '),
        ])->values();
    @endphp
    <script>
        if (window.trk) { trk.initiateCheckout(@json($trkItems)); }
    </script>

    <script>
        (function () {
            var CSRF = '{{ csrf_token() }}';
            var HAS_ADDRESSES = {{ $hasAddresses ? 'true' : 'false' }};
            var BASE_TOTAL = {{ (float) $totals['total'] }};
            var U = {
                store: '{{ route('checkout.address.store') }}',
                base: '{{ url('/checkout/addresses') }}',
                cities: '{{ url('/checkout/cities') }}',
                areas: '{{ url('/checkout/areas') }}',
                delivery: '{{ route('checkout.delivery') }}'
            };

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

            function money(n) { return '৳' + Math.round(n).toLocaleString('en-US'); }

            /* ----- mode switch ----- */
            var listBox = $('co-list'), newBox = $('co-new');

            function mode(which) {
                var isNew = which === 'new';
                listBox.hidden = isNew;
                newBox.hidden = !isNew;
                $('co-m-list').classList.toggle('active', !isNew);
                $('co-m-new').classList.toggle('active', isNew);
            }

            $('co-m-list').addEventListener('click', function () { mode('list'); });
            $('co-m-new').addEventListener('click', function () { resetForm(); mode('new'); });

            /* ----- select / delete / edit ----- */
            document.querySelectorAll('.co-addr').forEach(function (card) {
                card.addEventListener('click', function (e) {
                    if (e.target.closest('.co-aact')) { return; }
                    if (card.classList.contains('selected')) { return; }

                    // delivery methods depend on the address city, so reload after selecting
                    send(U.base + '/' + card.dataset.id + '/select', 'POST').then(function () { window.location.reload(); });
                });

                card.querySelector('.js-del').addEventListener('click', function () {
                    if (!confirm('Delete this address?')) { return; }
                    send(U.base + '/' + card.dataset.id, 'DELETE').then(function () { window.location.reload(); });
                });

                card.querySelector('.js-edit').addEventListener('click', function (e) {
                    var a = JSON.parse(e.currentTarget.dataset.address);
                    fillForm(a);
                    mode('new');
                });
            });

            /* ----- form ----- */
            var f = {
                id: $('f-id'), name: $('f-name'), phone: $('f-phone'), address: $('f-address'),
                division: $('f-division'), city: $('f-city'), area: $('f-area')
            };
            var currentLabel = 'home';

            function setLabel(l) {
                currentLabel = l;
                document.querySelectorAll('.co-pill').forEach(function (p) { p.classList.toggle('active', p.dataset.label === l); });
            }
            document.querySelectorAll('.co-pill').forEach(function (p) {
                p.addEventListener('click', function () { setLabel(p.dataset.label); });
            });

            function options(select, rows, placeholder, selected) {
                select.innerHTML = '<option value="">' + placeholder + '</option>';
                rows.forEach(function (r) {
                    var o = document.createElement('option');
                    o.value = r.id; o.textContent = r.name;
                    if (String(r.id) === String(selected)) { o.selected = true; }
                    select.appendChild(o);
                });
                select.disabled = rows.length === 0;
            }

            function loadCities(divisionId, selectedCity, selectedArea) {
                options(f.city, [], 'Select city'); options(f.area, [], 'Select area');
                if (!divisionId) { return Promise.resolve(); }

                return fetch(U.cities + '/' + divisionId, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (rows) {
                        options(f.city, rows, 'Select city', selectedCity);
                        return selectedCity ? loadAreas(selectedCity, selectedArea) : null;
                    });
            }

            function loadAreas(cityId, selectedArea) {
                options(f.area, [], 'Select area');
                if (!cityId) { return Promise.resolve(); }

                return fetch(U.areas + '/' + cityId, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (rows) { options(f.area, rows, 'Select area', selectedArea); });
            }

            f.division.addEventListener('change', function () { loadCities(f.division.value); });
            f.city.addEventListener('change', function () { loadAreas(f.city.value); });

            function clearErrors() { Object.keys(f).forEach(function (k) { f[k].classList.remove('err'); }); }

            function resetForm() {
                clearErrors();
                f.id.value = '';
                f.name.value = '{{ addslashes($customer->name) }}';
                f.phone.value = '{{ $customer->phone }}';
                f.address.value = '';
                f.division.value = '';
                options(f.city, [], 'Select city'); options(f.area, [], 'Select area');
                setLabel('home');
                $('co-form-title').textContent = 'Save a new address';
            }

            function fillForm(a) {
                clearErrors();
                f.id.value = a.id;
                f.name.value = a.name || '';
                f.phone.value = a.phone || '';
                f.address.value = a.address || '';
                f.division.value = a.division_id || '';
                setLabel(['home', 'office', 'partner', 'other'].indexOf(a.label) > -1 ? a.label : 'home');
                $('co-form-title').textContent = 'Edit address';
                loadCities(a.division_id, a.city_id, a.area_id);
            }

            $('co-cancel').addEventListener('click', function () {
                resetForm();
                mode(HAS_ADDRESSES ? 'list' : 'new');
            });

            var fieldMap = { name: 'name', phone: 'phone', address: 'address', division_id: 'division', city_id: 'city', area_id: 'area' };

            $('co-form').addEventListener('submit', function (e) {
                e.preventDefault();
                clearErrors();

                var body = {
                    name: f.name.value.trim(),
                    phone: f.phone.value.trim(),
                    address: f.address.value.trim(),
                    division_id: f.division.value ? parseInt(f.division.value, 10) : null,
                    city_id: f.city.value ? parseInt(f.city.value, 10) : null,
                    area_id: f.area.value ? parseInt(f.area.value, 10) : null,
                    label: currentLabel
                };

                var id = f.id.value;
                var btn = $('co-save');
                btn.disabled = true;

                send(id ? U.base + '/' + id : U.store, id ? 'PUT' : 'POST', body).then(function (res) {
                    btn.disabled = false;

                    if (res.ok) { window.location.reload(); return; }

                    if (res.status === 401) { window.location.href = '{{ route('login') }}'; return; }

                    if (res.status === 422 && res.j.errors) {
                        Object.keys(res.j.errors).forEach(function (k) {
                            if (fieldMap[k]) { f[fieldMap[k]].classList.add('err'); }
                        });
                        coToast(firstError(res, 'Please check the form'));
                        return;
                    }

                    coToast(res.j.message || 'Could not save the address');
                }).catch(function () { btn.disabled = false; coToast('Something went wrong. Try again.'); });
            });

            /* ----- delivery: update shipping + total ----- */
            function applyDelivery() {
                var r = document.querySelector('input[name="delivery"]:checked');
                if (!r) { return; }
                var c = parseFloat(r.dataset.charge) || 0;
                $('co-ship').textContent = money(c);
                $('co-total').textContent = money(BASE_TOTAL + c);
            }
            document.querySelectorAll('input[name="delivery"]').forEach(function (r) { r.addEventListener('change', applyDelivery); });
            applyDelivery();

            /* ----- summary: details + place order ----- */
            $('co-items').querySelector('button').addEventListener('click', function () {
                $('co-items').classList.toggle('open');
            });

            $('co-pay').addEventListener('click', function () {
                var btn = $('co-pay');

                if (!document.querySelector('.co-addr.selected')) { coToast('Please select or add a shipping address'); return; }

                var d = document.querySelector('input[name="delivery"]:checked');
                if (!d) { coToast('Please choose a delivery method'); return; }

                btn.disabled = true;
                btn.textContent = 'Please wait...';

                send(U.delivery, 'POST', {
                    delivery_type_id: parseInt(d.value, 10),
                    instruction: ($('co-note') ? $('co-note').value.trim() : '')
                }).then(function (res) {
                    if (res.ok && res.j.redirect) { window.location.href = res.j.redirect; return; }

                    btn.disabled = false;
                    btn.textContent = 'Proceed to Pay';

                    if (res.status === 401) { window.location.href = '{{ route('login') }}'; return; }

                    coToast(firstError(res, 'Could not continue'));
                }).catch(function () {
                    btn.disabled = false;
                    btn.textContent = 'Proceed to Pay';
                    coToast('Something went wrong. Try again.');
                });
            });

            /* ----- discount code ----- */
            var COUPON_ON = {{ $coupon ? 'true' : 'false' }};

            $('co-coupon-btn').addEventListener('click', function () {
                if (COUPON_ON) {
                    send('{{ route('cart.coupon.remove') }}', 'DELETE').then(function () { window.location.reload(); });
                    return;
                }

                send('{{ route('cart.coupon.apply') }}', 'POST', { code: $('co-coupon').value.trim() }).then(function (res) {
                    if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                    if (res.ok) { window.location.reload(); return; }
                    coToast(firstError(res, 'Could not apply the code'));
                });
            });

            /* ----- reward points ----- */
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

            mode(HAS_ADDRESSES ? 'list' : 'new');
        })();
    </script>
@endsection