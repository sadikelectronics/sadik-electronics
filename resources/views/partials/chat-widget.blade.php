@php
    $isProduct = request()->routeIs('product.show');

    $chat = \App\Support\SiteCache::remember('site.chat', fn() => [
        'associates' => \App\Models\ChatAssociate::where('status', 'active')->orderBy('sort')->with('image')->get(),
        'numbers' => \App\Models\ChatNumber::where('status', 'active')->orderBy('sort')->get(),
    ]);
    $associates = $chat['associates'];
    $numbers = $chat['numbers'];

    // On a product page, chat goes to a Product Chat number with the product link
    $direct = ($isProduct && $numbers->isNotEmpty()) ? $numbers->random() : null;

    $message = fn(string $url) => rawurlencode("Hi, is there anyone to assist me?\n\nSent from: " . $url);
@endphp

@if ($direct || $associates->isNotEmpty())
    <style>
        .cw {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 150;
            font-family: Inter, sans-serif;
        }

        .cw-btn {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 0;
            background: var(--primary);
            color: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(15, 118, 110, .4);
            text-decoration: none;
            transition: transform .15s;
        }

        .cw-btn:hover {
            transform: scale(1.06);
            background: var(--secondary);
        }

        .cw-btn svg {
            width: 28px;
            height: 28px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .cw-panel {
            position: absolute;
            right: 0;
            bottom: 72px;
            width: 320px;
            max-width: calc(100vw - 32px);
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, .2);
            overflow: hidden;
            display: none;
        }

        .cw-panel.open {
            display: block;
        }

        .cw-head {
            background: var(--primary);
            color: #fff;
            padding: 16px 18px;
        }

        .cw-head b {
            display: block;
            font: 700 17px 'Plus Jakarta Sans', sans-serif;
        }

        .cw-head span {
            font-size: 13px;
            opacity: .9;
        }

        .cw-list {
            max-height: 340px;
            overflow-y: auto;
        }

        .cw-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: var(--text);
            text-decoration: none;
            border-bottom: 1px solid #F1F5F4;
        }

        .cw-item:hover {
            background: var(--bg);
        }

        .cw-ava {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            flex: none;
            background: #E5F2EF;
            display: grid;
            place-items: center;
            color: var(--primary);
        }

        .cw-ava svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .cw-item div b {
            display: block;
            font: 600 15px Inter, sans-serif;
        }

        .cw-item div small {
            color: var(--primary);
            font-size: 12.5px;
        }

        @media (max-width: 700px) {
            .cw {
                right: 14px;
                bottom: 70px;
            }

            .cw-btn {
                width: 52px;
                height: 52px;
            }
        }
    </style>

    <div class="cw">
        @if ($direct)
            <a class="cw-btn" aria-label="Chat on WhatsApp" target="_blank" rel="noopener"
                href="https://wa.me/{{ $direct->waNumber() }}?text={{ $message(url()->current()) }}">
                <svg viewBox="0 0 24 24">
                    <path d="M21 12a9 9 0 0 1-13.3 7.9L3 21l1.2-4.5A9 9 0 1 1 21 12z" />
                    <path d="M8.5 9.5c.3 2.4 2.6 4.7 5 5l1.3-1.2-1.7-1-.9.6a3.5 3.5 0 0 1-1.7-1.7l.6-.9-1-1.7z" />
                </svg>
            </a>
        @else
            <div class="cw-panel" id="cw-panel">
                <div class="cw-head">
                    <b>Chat with us</b>
                    <span>Our team is ready to help on WhatsApp</span>
                </div>
                <div class="cw-list">
                    @foreach ($associates as $a)
                        <a class="cw-item" target="_blank" rel="noopener"
                            href="https://wa.me/{{ $a->waNumber() }}?text={{ $message(url('/')) }}">
                            @if ($a->image?->url)
                                <img class="cw-ava" src="{{ $a->image->url }}" alt="">
                            @else
                                <span class="cw-ava"><svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M4 21a8 8 0 0 1 16 0" />
                                    </svg></span>
                            @endif
                            <div>
                                <b>{{ $a->phone }}</b>
                                <small>Chat on WhatsApp</small>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <button type="button" class="cw-btn" id="cw-toggle" aria-label="Chat with us">
                <svg viewBox="0 0 24 24">
                    <path d="M21 12a9 9 0 0 1-13.3 7.9L3 21l1.2-4.5A9 9 0 1 1 21 12z" />
                    <path d="M8.5 9.5c.3 2.4 2.6 4.7 5 5l1.3-1.2-1.7-1-.9.6a3.5 3.5 0 0 1-1.7-1.7l.6-.9-1-1.7z" />
                </svg>
            </button>

            <script>
                (function () {
                    var panel = document.getElementById('cw-panel'), btn = document.getElementById('cw-toggle');

                    btn.addEventListener('click', function (e) { e.stopPropagation(); panel.classList.toggle('open'); });
                    document.addEventListener('click', function (e) { if (!panel.contains(e.target)) { panel.classList.remove('open'); } });
                })();
            </script>
        @endif
    </div>
@endif
