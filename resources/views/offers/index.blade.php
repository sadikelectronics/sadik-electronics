@extends('layouts.store')
@section('title', 'Latest Offers — Sadik Electronics')

@section('content')
    <style>
        .of-wrap {
            max-width: none;
            margin: 0;
            padding: 24px 8px 48px;
        }

        .of-wrap h1 {
            margin: 0 0 20px;
            font: 700 24px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .of-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .of-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(160deg, var(--primary), var(--secondary));
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }

        .of-card>a.of-img {
            display: block;
        }

        .of-card img {
            display: block;
            width: 100%;
            height: auto;
        }

        .of-fallback {
            aspect-ratio: 4 / 5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #fff;
            font: 800 28px 'Plus Jakarta Sans', sans-serif;
            text-align: center;
        }

        .of-over {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding-bottom: 6%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 22px;
            pointer-events: none;
        }

        .of-over>* {
            pointer-events: auto;
        }

        .of-timer {
            display: flex;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .12);
            padding: 12px 6px;
        }

        .of-timer div {
            min-width: 70px;
            text-align: center;
            padding: 0 10px;
            border-right: 1px solid var(--border);
        }

        .of-timer div:last-child {
            border-right: 0;
        }

        .of-timer b {
            display: block;
            font: 700 20px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            line-height: 1.2;
        }

        .of-timer small {
            font-size: 12px;
            color: var(--muted);
            letter-spacing: .5px;
        }

        .of-btn {
            background: #fff;
            color: var(--text);
            border-radius: 999px;
            padding: 9px 22px;
            font: 500 14px Inter, sans-serif;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
        }

        .of-btn:hover {
            background: var(--primary);
            color: #fff;
        }

        .of-empty {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 56px 20px;
            text-align: center;
            color: var(--text);
        }

        .of-empty h2 {
            margin: 0 0 8px;
            font: 700 20px 'Plus Jakarta Sans', sans-serif;
            color: var(--secondary);
        }

        .of-empty p {
            margin: 0 0 18px;
            color: var(--muted);
        }

        .of-empty a {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            border-radius: 6px;
            padding: 10px 22px;
            text-decoration: none;
            font: 600 14px Inter, sans-serif;
        }

        @media (max-width: 700px) {
            .of-grid {
                grid-template-columns: 1fr;
            }

            .of-timer div {
                min-width: 58px;
                padding: 0 8px;
            }
        }
    </style>

    <div class="of-wrap">
        <h1>Latest Offers</h1>

        @if ($offers->count())
            <div class="of-grid">
                @foreach ($offers as $offer)
                    @php
                        $url = Route::has('offers.show') ? route('offers.show', $offer->slug) : '#';
                    @endphp

                    <div class="of-card">
                        <a class="of-img" href="{{ $url }}">
                            @if ($offer->image?->url)
                                <img src="{{ $offer->image->url }}" alt="{{ $offer->name }}" loading="lazy">
                            @else
                                <div class="of-fallback">{{ $offer->name }}</div>
                            @endif
                        </a>

                        <div class="of-over">
                            @if ($offer->show_timer)
                                <div class="of-timer" data-end="{{ $offer->ends_at->toIso8601String() }}">
                                    <div><b data-d>00</b><small>DAY</small></div>
                                    <div><b data-h>00</b><small>HRS</small></div>
                                    <div><b data-m>00</b><small>MIN</small></div>
                                    <div><b data-s>00</b><small>SEC</small></div>
                                </div>
                            @endif

                            <a class="of-btn" href="{{ $url }}">View Details</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="of-empty">
                <h2>No offers are running right now</h2>
                <p>New deals are added often. Please check back soon.</p>
                <a href="{{ url('/') }}">Continue shopping</a>
            </div>
        @endif
    </div>

    <script>
        (function () {
            var timers = document.querySelectorAll('.of-timer[data-end]');

            if (!timers.length) {
                return;
            }

            function pad(n) { return String(n).padStart(2, '0'); }

            function tick() {
                var now = Date.now();

                timers.forEach(function (el) {
                    var left = Math.max(0, Math.floor((new Date(el.dataset.end).getTime() - now) / 1000));

                    el.querySelector('[data-d]').textContent = pad(Math.floor(left / 86400));
                    el.querySelector('[data-h]').textContent = pad(Math.floor(left % 86400 / 3600));
                    el.querySelector('[data-m]').textContent = pad(Math.floor(left % 3600 / 60));
                    el.querySelector('[data-s]').textContent = pad(left % 60);
                });
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
@endsection