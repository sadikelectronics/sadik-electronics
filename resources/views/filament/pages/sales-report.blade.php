<x-filament-panels::page>
    <style>
        .sr-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 12px;
        }

        .sr-card {
            border: 1px solid rgba(128, 128, 128, .25);
            border-radius: 10px;
            padding: 14px 16px;
        }

        .sr-card small {
            display: block;
            opacity: .7;
            font-size: 12.5px;
            margin-bottom: 4px;
        }

        .sr-card b {
            font-size: 22px;
            font-weight: 700;
        }

        .sr-wrap {
            overflow-x: auto;
        }

        .sr-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .sr-table th,
        .sr-table td {
            padding: 9px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(128, 128, 128, .2);
            white-space: nowrap;
        }

        .sr-table th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .03em;
            opacity: .7;
        }

        .sr-table .n {
            text-align: right;
        }

        .sr-table td.name {
            white-space: normal;
            min-width: 220px;
        }

        .sr-empty {
            padding: 18px 4px;
            opacity: .65;
        }

        .sr-range {
            opacity: .7;
            font-size: 13.5px;
        }

        .sr-ytitle {
            font-size: 12px;
            opacity: .7;
            margin-bottom: 6px;
        }

        .sr-chart {
            display: grid;
            grid-template-columns: 88px minmax(0, 1fr);
        }

        .sr-y {
            position: relative;
            height: 260px;
        }

        .sr-y span {
            position: absolute;
            right: 8px;
            transform: translateY(50%);
            font-size: 11px;
            opacity: .8;
            white-space: nowrap;
        }

        .sr-plot {
            position: relative;
            height: 260px;
            display: flex;
            align-items: flex-end;
            gap: 2px;
            border-left: 1px solid rgba(128, 128, 128, .45);
            border-bottom: 1px solid rgba(128, 128, 128, .45);
        }

        .sr-gl {
            position: absolute;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(128, 128, 128, .2);
        }

        .sr-b {
            position: relative;
            z-index: 1;
            flex: 1;
            min-width: 0;
            background: #0F766E;
            transition: height .3s, filter .15s;
        }

        .sr-b.cur {
            background: #FF5722;
        }

        .sr-b:hover {
            filter: brightness(1.15);
        }

        .sr-months {
            display: flex;
            gap: 2px;
            margin-top: 6px;
        }

        .sr-months span {
            flex: 1;
            min-width: 0;
            text-align: center;
            font-size: 12px;
            opacity: .8;
        }

        .sr-note {
            opacity: .65;
            font-size: 12.5px;
            margin-top: 10px;
        }

        @media (max-width: 640px) {
            .sr-chart {
                grid-template-columns: 66px minmax(0, 1fr);
            }

            .sr-y,
            .sr-plot {
                height: 220px;
            }

            .sr-y span {
                font-size: 9.5px;
                right: 5px;
            }

            .sr-months span {
                font-size: 10px;
            }
        }
    </style>

    {{ $this->form }}

    @php
        // Nice round scale for the left side (about 4 steps)
        $maxMonth = max($monthly);
        $maxMonth = $maxMonth > 0 ? $maxMonth : 1000;
        $rawStep = $maxMonth / 4;
        $mag = 10 ** floor(log10($rawStep));
        $step = $mag;
        foreach ([1, 2, 2.5, 5, 10] as $f) {
            if ($f * $mag >= $rawStep) {
                $step = $f * $mag;
                break;
            }
        }
        $top = ceil($maxMonth / $step) * $step;
        $ticks = [];
        for ($t = 0; $t <= $top + 0.0001; $t += $step) {
            $ticks[] = $t;
        }
        $curMonth = (int) now('Asia/Dhaka')->month;
    @endphp

    <x-filament::section :heading="'Monthly sales ' . $year . ' — ৳ ' . number_format(array_sum($monthly))">
        <div class="sr-ytitle">Amount (৳)</div>

        <div class="sr-chart">
            <div class="sr-y">
                @foreach ($ticks as $t)
                    <span style="bottom: {{ $t / $top * 100 }}%">৳ {{ number_format($t) }}</span>
                @endforeach
            </div>

            <div class="sr-plot">
                @foreach ($ticks as $t)
                    <i class="sr-gl" style="bottom: {{ $t / $top * 100 }}%"></i>
                @endforeach

                @foreach ($monthly as $m => $v)
                    <div class="sr-b {{ $m === $curMonth ? 'cur' : '' }}" style="height: {{ round($v / $top * 100, 2) }}%"
                        title="{{ \Illuminate\Support\Carbon::create($year, $m, 1)->format('F Y') }}: ৳ {{ number_format($v) }}">
                    </div>
                @endforeach
            </div>

            <div></div>

            <div class="sr-months">
                @foreach (range(1, 12) as $m)
                    <span>{{ \Illuminate\Support\Carbon::create($year, $m, 1)->format('M') }}</span>
                @endforeach
            </div>
        </div>

        <div class="sr-note">Sales are the full order amount after discounts, including delivery. The current month is
            orange. Hover a bar to see the exact amount. Follows the executive and product filters, not the date range.
        </div>
    </x-filament::section>

    <div class="sr-range">Showing {{ $rangeLabel }}. Counts orders from Order Confirmed onward; cancelled orders are not
        included.</div>

    <div class="sr-cards">
        <div class="sr-card"><small>Orders</small><b>{{ number_format((int) $summary->orders) }}</b></div>
        <div class="sr-card"><small>Items sold</small><b>{{ number_format((int) $summary->units) }}</b></div>
        <div class="sr-card"><small>Total sales (after discounts)</small><b>৳
                {{ number_format((float) $summary->net) }}</b></div>
    </div>

    <x-filament::section heading="Products sold">
        @if ($products->isEmpty())
            <div class="sr-empty">No sales found for these filters.</div>
        @else
            <div class="sr-wrap">
                <table class="sr-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="n">Orders</th>
                            <th class="n">Quantity</th>
                            <th class="n">Average price</th>
                            <th class="n">Sales amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $r)
                            <tr>
                                <td class="name">{{ $r->product_name }}</td>
                                <td class="n">{{ number_format((int) $r->orders) }}</td>
                                <td class="n">{{ number_format((int) $r->qty) }}</td>
                                <td class="n">৳ {{ number_format($r->net / max((int) $r->qty, 1)) }}</td>
                                <td class="n"><b>৳ {{ number_format((float) $r->net) }}</b></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>

    <x-filament::section heading="By sales executive">
        @if ($executives->isEmpty())
            <div class="sr-empty">No sales found for these filters.</div>
        @else
            <div class="sr-wrap">
                <table class="sr-table">
                    <thead>
                        <tr>
                            <th>Sales executive</th>
                            <th class="n">Orders</th>
                            <th class="n">Items sold</th>
                            <th class="n">Sales amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($executives as $r)
                            <tr>
                                <td class="name">{{ $r->name }}</td>
                                <td class="n">{{ number_format((int) $r->orders) }}</td>
                                <td class="n">{{ number_format((int) $r->units) }}</td>
                                <td class="n"><b>৳ {{ number_format((float) $r->net) }}</b></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>

    <x-filament::section :heading="$byMonth ? 'Sales by month' : 'Sales by day'">
        @if ($trend->isEmpty())
            <div class="sr-empty">No sales found for these filters.</div>
        @else
            <div class="sr-wrap">
                <table class="sr-table">
                    <thead>
                        <tr>
                            <th>{{ $byMonth ? 'Month' : 'Date' }}</th>
                            <th class="n">Orders</th>
                            <th class="n">Items sold</th>
                            <th class="n">Sales amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trend as $r)
                            <tr>
                                <td>{{ $byMonth ? \Illuminate\Support\Carbon::createFromFormat('Y-m', $r->bucket)->format('F Y') : \Illuminate\Support\Carbon::parse($r->bucket)->format('d M Y, D') }}
                                </td>
                                <td class="n">{{ number_format((int) $r->orders) }}</td>
                                <td class="n">{{ number_format((int) $r->units) }}</td>
                                <td class="n"><b>৳ {{ number_format((float) $r->net) }}</b></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>