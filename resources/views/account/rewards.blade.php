@extends('account.layout')
@section('title', 'My Reward Points — Sadik Electronics')

@push('styles')
    <style>
        .rw-title {
            margin: 0 0 18px;
            font-size: 22px;
            color: var(--primary);
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .rw-hero {
            background: var(--primary);
            color: #fff;
            border-radius: 10px;
            padding: 24px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .rw-hero .left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .rw-hero .gift {
            width: 64px;
            height: 64px;
            stroke: rgba(255, 255, 255, .55);
            fill: none;
            stroke-width: 1.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .rw-hero small {
            font-size: 14px;
            opacity: .9;
        }

        .rw-hero .pts {
            font: 800 40px 'Plus Jakarta Sans', sans-serif;
            line-height: 1.1;
        }

        .rw-hero .upd {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
        }

        .rw-hero .upd svg {
            width: 18px;
            height: 18px;
            stroke: #fff;
            fill: none;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .rw-hero .upd b {
            display: block;
            font-size: 15px;
        }

        .tiers {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin: 22px 0 8px;
        }

        .tier {
            background: #F5F5F5;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 22px 12px;
            text-align: center;
        }

        .tier .medal {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: #525252;
            margin: 0 auto 14px;
            display: grid;
            place-items: center;
        }

        .tier .medal svg {
            width: 40px;
            height: 40px;
            stroke: #fff;
            fill: none;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .tier h4 {
            margin: 0 0 4px;
            font: 500 16px 'Plus Jakarta Sans', sans-serif;
        }

        .tier small {
            color: var(--muted);
            font-size: 12.5px;
        }

        .tier.current {
            background: #E7F3F1;
            border-color: var(--primary);
            box-shadow: 0 0 0 1px var(--primary) inset;
        }

        .tier.current .medal {
            background: var(--primary);
        }

        .tier .you {
            display: inline-block;
            margin-top: 8px;
            background: var(--primary);
            color: #fff;
            border-radius: 99px;
            padding: 2px 12px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .next-note {
            color: var(--muted);
            font-size: 14px;
            margin: 6px 0 0;
        }

        .act-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 28px 0 12px;
        }

        .act-head h3 {
            margin: 0;
            font: 500 22px 'Plus Jakarta Sans', sans-serif;
        }

        .act-head a {
            color: var(--muted);
            font-size: 14px;
        }

        table.act {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        table.act th {
            background: #F5F5F5;
            padding: 14px 12px;
            text-align: center;
            font: 600 14px Inter, sans-serif;
            color: #4B5563;
            border-right: 1px solid var(--border);
        }

        table.act td {
            padding: 13px 12px;
            text-align: center;
            border-top: 1px solid var(--border);
            font-size: 14px;
        }

        table.act td.l {
            text-align: left;
        }

        .plus {
            color: #16A34A;
            font-weight: 700;
        }

        .minus {
            color: #DC2626;
            font-weight: 700;
        }

        .dash {
            color: #9CA3AF;
        }

        .info {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 18px 0;
            border-bottom: 1px solid var(--border);
        }

        .info:last-child {
            border-bottom: 0;
        }

        .info .ic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--primary);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .info .ic svg {
            width: 20px;
            height: 20px;
            stroke: var(--primary);
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .info h4 {
            margin: 0 0 4px;
            font: 500 18px 'Plus Jakarta Sans', sans-serif;
        }

        .info p {
            margin: 0;
            font-size: 15px;
        }

        /* ---------- Tablet ---------- */
        @media (max-width: 900px) {
            .tiers {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .rw-title {
                font-size: 19px;
                margin: 0 0 12px;
                padding-bottom: 10px;
            }

            /* hero */
            .rw-hero {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                padding: 16px;
                border-radius: 8px;
            }

            .rw-hero .left {
                gap: 12px;
            }

            .rw-hero .gift {
                width: 46px;
                height: 46px;
            }

            .rw-hero small {
                font-size: 13px;
            }

            .rw-hero .pts {
                font-size: 30px;
            }

            .rw-hero .upd {
                gap: 8px;
                font-size: 12.5px;
                padding-top: 12px;
                border-top: 1px solid rgba(255, 255, 255, .25);
            }

            .rw-hero .upd svg {
                width: 16px;
                height: 16px;
            }

            .rw-hero .upd b {
                font-size: 14px;
                display: inline;
                margin-left: 4px;
            }

            /* tiers */
            .tiers {
                gap: 10px;
                margin: 14px 0 6px;
            }

            .tier {
                padding: 14px 8px;
                border-radius: 8px;
            }

            .tier .medal {
                width: 56px;
                height: 56px;
                margin-bottom: 8px;
            }

            .tier .medal svg {
                width: 26px;
                height: 26px;
            }

            .tier h4 {
                font-size: 14px;
            }

            .tier small {
                font-size: 11.5px;
                display: block;
                line-height: 1.35;
            }

            .tier .you {
                margin-top: 6px;
                padding: 2px 10px;
                font-size: 11px;
            }

            .next-note {
                font-size: 13px;
            }

            /* activity header */
            .act-head {
                margin: 20px 0 10px;
            }

            .act-head h3 {
                font-size: 18px;
            }

            .act-head a {
                font-size: 13px;
            }

            /* activity table -> cards: date + activity on the left, amount on the right */
            table.act,
            table.act tbody {
                display: block;
                width: 100%;
            }

            table.act {
                border-radius: 8px;
            }

            table.act thead {
                display: none;
            }

            table.act tr {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                column-gap: 12px;
                row-gap: 2px;
                padding: 12px;
                border-top: 1px solid var(--border);
            }

            table.act tbody tr:first-child {
                border-top: 0;
            }

            table.act td {
                padding: 0;
                border: 0;
                text-align: left;
            }

            table.act td:nth-child(1) {
                grid-column: 1;
                grid-row: 1;
                font-size: 12px;
                color: var(--muted);
            }

            table.act td:nth-child(2) {
                grid-column: 1;
                grid-row: 2;
                font-size: 13.5px;
                line-height: 1.45;
                overflow-wrap: anywhere;
            }

            table.act td:nth-child(n+3) {
                grid-column: 2;
                grid-row: 1 / span 2;
                align-self: center;
                text-align: right;
                font-size: 15px;
                font-weight: 700;
            }

            table.act td:has(> .dash) {
                display: none;
            }

            table.act td[colspan] {
                grid-column: 1 / -1;
                grid-row: auto;
                text-align: center;
                padding: 18px 8px !important;
                font-size: 13.5px;
            }

            /* info rows */
            .info {
                gap: 12px;
                padding: 14px 0;
            }

            .info .ic {
                width: 34px;
                height: 34px;
            }

            .info .ic svg {
                width: 17px;
                height: 17px;
            }

            .info h4 {
                font-size: 15.5px;
            }

            .info p {
                font-size: 13.5px;
                line-height: 1.55;
            }
        }
    </style>
@endpush

@php
    $starCircle = '<circle cx="12" cy="12" r="10"/><polygon points="12 7 13.5 10.3 17 10.8 14.5 13.2 15.1 16.7 12 15 8.9 16.7 9.5 13.2 7 10.8 10.5 10.3 12 7"/>';
    $ring = '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6.5"/><polygon points="12 8.5 13 10.8 15.5 11.1 13.7 12.8 14.2 15.3 12 14 9.8 15.3 10.3 12.8 8.5 11.1 11 10.8 12 8.5"/>';
    $award = '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>';
    $icons = [$starCircle, $ring, $award, $award];

    $perPoint = (float) $setting->purchase_per_point;
    $takaValue = (float) $setting->taka_per_point;
@endphp

@section('account')
    <h2 class="rw-title">My Reward Points</h2>

    <div class="rw-hero">
        <div class="left">
            <svg class="gift" viewBox="0 0 24 24">
                <rect x="3" y="8" width="18" height="4" rx="1" />
                <path d="M12 8v13" />
                <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7" />
                <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5" />
            </svg>
            <div>
                <small>Points Overview</small>
                <div class="pts">{{ number_format($points) }}</div>
            </div>
        </div>
        <div class="upd">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <path d="M16 2v4" />
                <path d="M8 2v4" />
                <path d="M3 10h18" />
            </svg>
            <div>Last Updated<b>{{ $lastUpdated ? $lastUpdated->format('d M Y') : 'N/A' }}</b></div>
        </div>
    </div>

    <div class="tiers">
        @foreach ($tiers as $i => $tier)
            <div class="tier {{ $currentTier && $currentTier['name'] === $tier['name'] ? 'current' : '' }}">
                <div class="medal"><svg viewBox="0 0 24 24">{!! $icons[$i] !!}</svg></div>
                <h4>{{ $tier['name'] }}</h4>
                <small>{{ number_format($tier['min']) }} - {{ number_format($tier['max']) }} Points</small>
                @if ($currentTier && $currentTier['name'] === $tier['name'])
                    <div><span class="you">Your tier</span></div>
                @endif
            </div>
        @endforeach
    </div>

    @if ($nextTier)
        <p class="next-note">
            Earn {{ number_format($nextTier['min'] - $points) }} more points to reach <strong>{{ $nextTier['name'] }}</strong>.
        </p>
    @endif

    <div class="act-head">
        <h3>Recent Activity</h3>
        @if ($more)
            <a href="{{ route('account.rewards') }}">View less ⌃</a>
        @else
            <a href="{{ route('account.rewards', ['more' => 1]) }}">View more ⌄</a>
        @endif
    </div>

    <table class="act">
        <thead>
            <tr>
                <th>Date</th>
                <th>Activity</th>
                <th>Earned</th>
                <th>Spent</th>
                <th style="border-right:0">Expired</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($activities as $t)
                @php
                    $earned = in_array($t->type, ['earned', 'reversed', 'adjusted'], true) ? $t->points : null;
                    $spent = $t->type === 'spent' ? abs($t->points) : null;
                    $expired = $t->type === 'expired' ? abs($t->points) : null;
                    $orderCode = $t->order?->code;
                    $activity = match ($t->type) {
                        'earned' => 'Earned from order ' . ($orderCode ?? ''),
                        'reversed' => 'Reversed — order ' . ($orderCode ?? ''),
                        'spent' => 'Spent at checkout' . ($orderCode ? ' (order ' . $orderCode . ')' : ''),
                        'adjusted' => 'Adjustment' . ($t->note ? ' — ' . $t->note : ''),
                        'expired' => 'Points expired',
                        default => ucfirst($t->type),
                    };
                @endphp
                <tr>
                    <td>{{ $t->created_at->format('d M Y') }}</td>
                    <td class="l">{{ $activity }}</td>
                    <td>
                        @if ($earned !== null)
                            <span
                                class="{{ $earned >= 0 ? 'plus' : 'minus' }}">{{ $earned >= 0 ? '+' : '−' }}{{ number_format(abs($earned)) }}</span>
                        @else <span class="dash">-</span> @endif
                    </td>
                    <td>@if ($spent !== null) <span class="minus">{{ number_format($spent) }}</span> @else <span
                    class="dash">-</span> @endif</td>
                    <td>@if ($expired !== null) {{ number_format($expired) }} @else <span class="dash">-</span> @endif</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="dash" style="padding:26px">No reward activity yet. Points are added when your order
                        is delivered.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:26px">
        <div class="info">
            <div class="ic"><svg viewBox="0 0 24 24">
                    <circle cx="8" cy="8" r="6" />
                    <path d="M18.09 10.37A6 6 0 1 1 10.34 18" />
                    <path d="M7 6h1v4" />
                    <path d="m16.71 13.88.7.71-2.82 2.82" />
                </svg></div>
            <div>
                <h4>Earn Reward Points by Orders</h4>
                <p>
                    @if ($perPoint > 0)
                        1 Reward Point for every {{ rtrim(rtrim(number_format($perPoint, 2), '0'), '.') }} Taka you spend!
                        Points are added once your order is delivered.
                    @else
                        Reward points are not active right now.
                    @endif
                </p>
            </div>
        </div>
        <div class="info">
            <div class="ic"><svg viewBox="0 0 24 24">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg></div>
            <div>
                <h4>How to Spend Reward Points</h4>
                <p>You can use your Reward Points directly at checkout! Each point is worth
                    ৳{{ rtrim(rtrim(number_format($takaValue, 2), '0'), '.') }}.</p>
            </div>
        </div>
    </div>
@endsection