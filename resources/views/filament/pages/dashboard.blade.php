<x-filament-panels::page>
    <style>
        .dx {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* ---------- hero ---------- */
        .dx-hero {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            padding: 26px 28px;
            color: #fff;
            background: linear-gradient(120deg, #0F766E 0%, #134E4A 100%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .dx-hero::before {
            content: '';
            position: absolute;
            right: -60px;
            top: -90px;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
        }

        .dx-hero::after {
            content: '';
            position: absolute;
            right: 140px;
            bottom: -120px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: rgba(255, 87, 34, .22);
        }

        .dx-hero>* {
            position: relative;
            z-index: 1;
        }

        .dx-hello {
            font: 700 26px/1.2 'Plus Jakarta Sans', Inter, sans-serif;
            letter-spacing: -.3px;
        }

        .dx-date {
            opacity: .85;
            margin-top: 6px;
            font-size: 14px;
        }

        .dx-acts {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dx-act {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 99px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 13.5px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .28);
            transition: background .15s, transform .15s;
        }

        .dx-act:hover {
            background: rgba(255, 255, 255, .26);
            transform: translateY(-1px);
        }

        .dx-act.primary {
            background: #FF5722;
            border-color: #FF5722;
        }

        .dx-act.primary:hover {
            background: #E64A19;
        }

        .dx-act svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ---------- number cards ---------- */
        .dx-kpis {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
        }

        .dx-kpi {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(128, 128, 128, .22);
            border-radius: 14px;
            padding: 18px 18px 12px 22px;
            background: color-mix(in srgb, currentColor 3%, transparent);
            transition: transform .18s, box-shadow .18s;
        }

        .dx-kpi:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, .14);
        }

        .dx-kpi::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--c);
        }

        .dx-kpi-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .dx-label {
            font-size: 13px;
            opacity: .75;
            font-weight: 500;
        }

        .dx-value {
            font: 700 26px/1.15 'Plus Jakarta Sans', Inter, sans-serif;
            margin-top: 6px;
            letter-spacing: -.3px;
        }

        .dx-ico {
            flex: none;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: color-mix(in srgb, var(--c) 16%, transparent);
            color: var(--c);
        }

        .dx-ico svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .dx-foot {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }

        .dx-delta {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 99px;
        }

        .dx-delta.up {
            color: #16A34A;
            background: rgba(22, 163, 74, .15);
        }

        .dx-delta.down {
            color: #DC2626;
            background: rgba(220, 38, 38, .15);
        }

        .dx-delta.flat {
            opacity: .75;
            background: rgba(128, 128, 128, .18);
        }

        .dx-vs {
            font-size: 12px;
            opacity: .6;
        }

        .dx-spark {
            margin-top: 8px;
            height: 40px;
        }

        .dx-spark svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* ---------- section titles ---------- */
        .dx-h {
            display: flex;
            align-items: center;
            gap: 10px;
            font: 700 17px 'Plus Jakarta Sans', Inter, sans-serif;
            margin-bottom: 14px;
        }

        .dx-badge {
            font: 700 12px Inter, sans-serif;
            padding: 3px 10px;
            border-radius: 99px;
            color: #fff;
            background: #FF5722;
        }

        .dx-sub {
            font-size: 13px;
            opacity: .65;
            font-weight: 400;
            font-family: Inter, sans-serif;
        }

        /* ---------- status counters ---------- */
        .dx-pills {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 12px;
        }

        .dx-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid rgba(128, 128, 128, .22);
            border-radius: 14px;
            text-decoration: none;
            color: inherit;
            background: color-mix(in srgb, currentColor 3%, transparent);
            transition: transform .15s, box-shadow .15s, border-color .15s;
        }

        .dx-pill:hover {
            transform: translateY(-2px);
            border-color: var(--c);
            box-shadow: 0 8px 20px color-mix(in srgb, var(--c) 22%, transparent);
        }

        .dx-pill-n {
            flex: none;
            min-width: 46px;
            height: 46px;
            padding: 0 8px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font: 700 19px 'Plus Jakarta Sans', Inter, sans-serif;
            color: #fff;
            background: var(--c);
        }

        .dx-pill-t {
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.25;
        }

        .dx-pill small {
            display: block;
            opacity: .6;
            font-size: 11.5px;
            font-weight: 500;
            margin-top: 2px;
        }

        .dx-pill.zero {
            opacity: .6;
        }

        .dx-pill.zero .dx-pill-n {
            background: rgba(128, 128, 128, .4);
        }

        /* ---------- panels ---------- */
        .dx-two {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .dx-card {
            border: 1px solid rgba(128, 128, 128, .22);
            border-radius: 14px;
            padding: 18px 20px;
            background: color-mix(in srgb, currentColor 3%, transparent);
        }

        .dx-card-h {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .dx-card-t {
            font: 700 16px 'Plus Jakarta Sans', Inter, sans-serif;
        }

        .dx-card-s {
            font-size: 12.5px;
            opacity: .65;
        }

        .dx-chart {
            display: flex;
            align-items: flex-end;
            gap: 4px;
            height: 190px;
        }

        .dx-bar {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            align-items: flex-end;
        }

        .dx-bar i {
            display: block;
            width: 100%;
            border-radius: 5px 5px 0 0;
            min-height: 3px;
            background: linear-gradient(180deg, #14B8A6, #0F766E);
            transition: filter .15s;
        }

        .dx-bar:hover i {
            filter: brightness(1.25);
        }

        .dx-bar.top i {
            background: linear-gradient(180deg, #FF8A65, #FF5722);
        }

        .dx-bar.zero i {
            background: rgba(128, 128, 128, .3);
        }

        .dx-axis {
            display: flex;
            gap: 4px;
            margin-top: 6px;
        }

        .dx-axis span {
            flex: 1;
            min-width: 0;
            text-align: center;
            font-size: 10.5px;
            opacity: .55;
        }

        .dx-chart-sum {
            display: flex;
            gap: 26px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .dx-chart-sum b {
            display: block;
            font: 700 22px 'Plus Jakarta Sans', Inter, sans-serif;
        }

        .dx-chart-sum small {
            font-size: 12px;
            opacity: .65;
        }

        .dx-rank {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .dx-row-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .dx-row-top span:first-child {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dx-row-top span:last-child {
            flex: none;
        }

        .dx-row-sub {
            font-size: 12px;
            opacity: .6;
            margin: 2px 0 6px;
        }

        .dx-track {
            height: 8px;
            border-radius: 99px;
            background: rgba(128, 128, 128, .2);
            overflow: hidden;
        }

        .dx-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #0F766E, #14B8A6);
        }

        .dx-fill.or {
            background: linear-gradient(90deg, #FF5722, #FF8A65);
        }

        .dx-no {
            opacity: .6;
            font-size: 13.5px;
            padding: 18px 0;
            text-align: center;
        }

        /* ---------- alert, recent orders, low stock ---------- */
        .dx-alert {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            border-radius: 14px;
            text-decoration: none;
            color: inherit;
            border: 1px solid rgba(245, 158, 11, .45);
            background: rgba(245, 158, 11, .12);
        }

        .dx-alert:hover {
            background: rgba(245, 158, 11, .2);
        }

        .dx-alert-ico {
            flex: none;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #F59E0B;
            color: #fff;
            font-size: 18px;
        }

        .dx-alert b {
            font-weight: 700;
        }

        .dx-alert span.go {
            margin-left: auto;
            font-weight: 700;
            font-size: 13px;
            color: #D97706;
            white-space: nowrap;
        }

        .dx-alert.cart {
            border-color: rgba(255, 87, 34, .45);
            background: rgba(255, 87, 34, .1);
        }

        .dx-alert.cart:hover {
            background: rgba(255, 87, 34, .18);
        }

        .dx-alert.cart .dx-alert-ico {
            background: #FF5722;
        }

        .dx-alert.cart span.go {
            color: #FF5722;
        }

        .dx-list {
            display: flex;
            flex-direction: column;
        }

        .dx-li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            text-decoration: none;
            color: inherit;
            border-top: 1px solid rgba(128, 128, 128, .18);
        }

        .dx-li:first-child {
            border-top: 0;
        }

        .dx-li:hover .dx-li-t {
            color: #14B8A6;
        }

        .dx-li-t {
            font-size: 13.5px;
            font-weight: 600;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dx-li-s {
            font-size: 12px;
            opacity: .6;
            margin-top: 2px;
        }

        .dx-li-r {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: none;
        }

        .dx-st {
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 99px;
            white-space: nowrap;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 16%, transparent);
        }

        .dx-amt {
            font-size: 13px;
            font-weight: 700;
        }

        .dx-stock {
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 99px;
            color: #fff;
            background: var(--c);
        }

        @media (max-width: 900px) {
            .dx-two {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 560px) {
            .dx-kpis {
                grid-template-columns: minmax(0, 1fr);
            }

            .dx-two {
                grid-template-columns: minmax(0, 1fr);
            }

            .dx-hero {
                padding: 20px 18px;
            }

            .dx-hello {
                font-size: 21px;
            }

            .dx-pills {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dx-pill {
                padding: 10px;
                gap: 9px;
            }

            .dx-pill-n {
                min-width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }
    </style>

    @php
        $icons = [
            'sales' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
            'orders' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
            'month' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        ];

        // Turn a list of numbers into SVG points (viewBox 100 x 32)
        $points = function (array $vals) {
            $n = count($vals);
            $max = max($vals);
            $min = min($vals);
            $out = [];

            foreach (array_values($vals) as $i => $v) {
                $x = $n > 1 ? $i / ($n - 1) * 100 : 50;
                $y = $max == $min ? 26 : 28 - (($v - $min) / ($max - $min)) * 24;
                $out[] = round($x, 1) . ',' . round($y, 1);
            }

            return $out;
        };
    @endphp

    <div class="dx">
        {{-- Greeting --}}
        <div class="dx-hero">
            <div>
                <div class="dx-hello">{{ $greeting }}, {{ $first }} 👋</div>
                <div class="dx-date">{{ $dateLabel }} ·
                    {{ $mine ? 'Here is how your orders are doing.' : 'Here is how the shop is doing today.' }}
                </div>
            </div>

            @if (count($actions))
                <div class="dx-acts">
                    @foreach ($actions as $a)
                        <a href="{{ $a['url'] }}" class="dx-act {{ $a['primary'] ? 'primary' : '' }}">
                            @if ($a['primary'])
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                            @endif
                            {{ $a['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($pendingReviews > 0)
            <a href="{{ $reviewsUrl }}" class="dx-alert">
                <div class="dx-alert-ico">★</div>
                <div><b>{{ $pendingReviews }}</b> {{ $pendingReviews === 1 ? 'review is' : 'reviews are' }} waiting for your
                    approval</div>
                <span class="go">Review now →</span>
            </a>
        @endif

        @if ($abandoned && $abandoned['total'] > 0)
            <a href="{{ $abandoned['url'] }}" class="dx-alert cart">
                <div class="dx-alert-ico">🛒</div>
                <div>
                    <b>{{ $abandoned['total'] }}</b> {{ $abandoned['total'] === 1 ? 'customer has' : 'customers have' }}
                    products in the cart without ordering and {{ $abandoned['total'] === 1 ? 'has' : 'have' }} not been
                    called yet
                    · <b>৳ {{ number_format($abandoned['value']) }}</b>
                </div>
                <span class="go">Open list →</span>
            </a>
        @endif

        {{-- Number cards --}}
        <div class="dx-kpis">
            @foreach ($cards as $c)
                @php
                    $pts = $points($c['series']);
                    $delta = $c['delta'];
                @endphp
                <div class="dx-kpi" style="--c: {{ $c['color'] }}">
                    <div class="dx-kpi-top">
                        <div>
                            <div class="dx-label">{{ $c['label'] }}</div>
                            <div class="dx-value">
                                {{ $c['money'] ? '৳ ' . number_format($c['value']) : number_format($c['value']) }}
                            </div>
                        </div>
                        <div class="dx-ico"><svg viewBox="0 0 24 24">{!! $icons[$c['icon']] !!}</svg></div>
                    </div>

                    <div class="dx-foot">
                        @if ($delta === null)
                            <span class="dx-delta up">★ New</span>
                        @elseif ($delta > 0)
                            <span class="dx-delta up">▲ {{ $delta }}%</span>
                        @elseif ($delta < 0)
                            <span class="dx-delta down">▼ {{ abs($delta) }}%</span>
                        @else
                            <span class="dx-delta flat">— 0%</span>
                        @endif
                        <span class="dx-vs">{{ $c['vs'] }}</span>
                    </div>

                    <div class="dx-spark">
                        <svg viewBox="0 0 100 32" preserveAspectRatio="none" aria-hidden="true">
                            <polygon points="0,32 {{ implode(' ', $pts) }} 100,32" fill="var(--c)" opacity=".14" />
                            <polyline points="{{ implode(' ', $pts) }}" fill="none" stroke="var(--c)" stroke-width="2.2"
                                stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke" />
                        </svg>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Orders that need work --}}
        <div>
            <div class="dx-h">
                {{ $mine ? 'Your open orders' : 'Orders that need attention' }}
                <span class="dx-badge">{{ $openTotal }}</span>
                <span class="dx-sub">Click a status to see those orders</span>
            </div>

            <div class="dx-pills">
                @foreach ($pills as $p)
                    <a href="{{ $p['url'] }}" class="dx-pill {{ $p['count'] === 0 ? 'zero' : '' }}"
                        style="--c: {{ $p['color'] }}">
                        <span class="dx-pill-n">{{ $p['count'] }}</span>
                        <span
                            class="dx-pill-t">{{ $p['label'] }}<small>{{ $p['count'] === 1 ? 'order' : 'orders' }}</small></span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="{{ $lowStock !== null ? 'dx-two' : '' }}">
            {{-- Recent orders --}}
            <div class="dx-card">
                <div class="dx-card-h">
                    <div class="dx-card-t">{{ $mine ? 'Your recent orders' : 'Recent orders' }}</div>
                    <div class="dx-card-s">Latest {{ count($recent) }}</div>
                </div>

                @if (count($recent))
                    <div class="dx-list">
                        @foreach ($recent as $o)
                            <a href="{{ $o['url'] }}" class="dx-li">
                                <div style="min-width:0">
                                    <div class="dx-li-t">{{ $o['code'] }}</div>
                                    <div class="dx-li-s">{{ $o['when'] }}</div>
                                </div>
                                <div class="dx-li-r">
                                    @if ($o['amount'] !== null)
                                        <span class="dx-amt">৳ {{ number_format($o['amount']) }}</span>
                                    @endif
                                    <span class="dx-st" style="--c: {{ $o['color'] }}">{{ $o['label'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="dx-no">No orders yet.</div>
                @endif
            </div>

            {{-- Low stock --}}
            @if ($lowStock !== null)
                <div class="dx-card">
                    <div class="dx-card-h">
                        <div class="dx-card-t">Low stock</div>
                        <div class="dx-card-s">{{ $lowStock['total'] }}
                            {{ $lowStock['total'] === 1 ? 'product' : 'products' }} at 5 or fewer</div>
                    </div>

                    @if (count($lowStock['items']))
                        <div class="dx-list">
                            @foreach ($lowStock['items'] as $p)
                                <a href="{{ $p['url'] }}" class="dx-li">
                                    <div class="dx-li-t" title="{{ $p['name'] }}">{{ $p['name'] }}</div>
                                    <div class="dx-li-r">
                                        <span class="dx-stock"
                                            style="--c: {{ $p['count'] === 0 ? '#DC2626' : ($p['count'] <= 2 ? '#FF5722' : '#F59E0B') }}">
                                            {{ $p['count'] === 0 ? 'Out of stock' : $p['count'] . ' left' }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="dx-no">All products have enough stock. 👍</div>
                    @endif
                </div>
            @endif
        </div>

        @if (!$mine)
            {{-- Last 30 days --}}
            <div class="dx-card">
                <div class="dx-card-h">
                    <div class="dx-card-t">Sales, last 30 days</div>
                    <div class="dx-card-s">Full order amount after discounts</div>
                </div>

                <div class="dx-chart-sum">
                    <div><b>৳ {{ number_format($chart['total']) }}</b><small>Total, 30 days</small></div>
                    @if ($chart['best'])
                        <div><b>৳ {{ number_format($chart['best']['sales']) }}</b><small>Best day ·
                                {{ $chart['best']['label'] }}</small></div>
                    @endif
                </div>

                <div class="dx-chart">
                    @foreach ($chart['days'] as $d)
                        @php $h = $chart['max'] > 0 ? max(3, round($d['sales'] / $chart['max'] * 100)) : 3; @endphp
                        <div class="dx-bar {{ $d['sales'] <= 0 ? 'zero' : '' }} {{ $chart['best'] && $d['label'] === $chart['best']['label'] ? 'top' : '' }}"
                            title="{{ $d['label'] }} · ৳ {{ number_format($d['sales']) }}">
                            <i style="height: {{ $h }}%"></i>
                        </div>
                    @endforeach
                </div>
                <div class="dx-axis">
                    @foreach ($chart['days'] as $i => $d)
                        <span>{{ $i % 5 === 0 || $i === 29 ? $d['short'] : '' }}</span>
                    @endforeach
                </div>
            </div>

            <div class="dx-two">
                {{-- Top products --}}
                <div class="dx-card">
                    <div class="dx-card-h">
                        <div class="dx-card-t">Top selling products</div>
                        <div class="dx-card-s">This month</div>
                    </div>

                    @if (count($topProducts))
                        <div class="dx-rank">
                            @foreach ($topProducts as $p)
                                <div>
                                    <div class="dx-row-top"><span title="{{ $p['name'] }}">{{ $loop->iteration }}.
                                            {{ $p['name'] }}</span><span>৳ {{ number_format($p['amount']) }}</span></div>
                                    <div class="dx-row-sub">{{ number_format($p['qty']) }} sold</div>
                                    <div class="dx-track">
                                        <div class="dx-fill" style="width: {{ $p['pct'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="dx-no">No sales yet this month.</div>
                    @endif
                </div>

                {{-- Executive ranking --}}
                <div class="dx-card">
                    <div class="dx-card-h">
                        <div class="dx-card-t">Sales executive ranking</div>
                        <div class="dx-card-s">This month</div>
                    </div>

                    @if (count($execs))
                        <div class="dx-rank">
                            @foreach ($execs as $e)
                                <div>
                                    <div class="dx-row-top"><span>{{ $loop->iteration }}. {{ $e['name'] }}</span><span>৳
                                            {{ number_format($e['amount']) }}</span></div>
                                    <div class="dx-row-sub">{{ number_format($e['orders']) }}
                                        {{ $e['orders'] === 1 ? 'order' : 'orders' }}</div>
                                    <div class="dx-track">
                                        <div class="dx-fill or" style="width: {{ $e['pct'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="dx-no">No sales yet this month.</div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>