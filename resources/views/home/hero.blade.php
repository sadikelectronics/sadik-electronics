@php
    $link = fn(?string $u) => filled($u) ? (preg_match('#^https?://#i', $u) ? $u : url($u)) : null;
    $slides = $sliders->filter(fn($s) => $s->image?->url)->values();
    $topUrl = $top?->image?->url;
    $bottomUrl = $bottom?->image?->url;
@endphp

@if ($slides->isNotEmpty() || $topUrl || $bottomUrl)
    <style>
        .home-wrap {
            padding: 16px 8px 4px;
        }

        .hs {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 18px;
        }

        .hs-slider {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 2 / 1;
            background: #E5F2EF;
        }

        .hs-track {
            position: absolute;
            inset: 0;
        }

        .hs-slide {
            position: absolute;
            inset: 0;
            transform: translateX(100%);
            visibility: hidden;
        }

        .hs-slide.anim {
            transition: transform .7s cubic-bezier(.65, 0, .35, 1);
        }

        .hs-slide.on {
            transform: translateX(0);
            visibility: visible;
        }

        .hs-slide.out {
            transform: translateX(-100%);
            visibility: visible;
        }

        .hs-slide a,
        .hs-slide img {
            display: block;
            width: 100%;
            height: 100%;
        }

        .hs-slide img {
            object-fit: cover;
        }

        .hs-dots {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .hs-dot {
            width: 9px;
            height: 9px;
            border-radius: 99px;
            border: 0;
            padding: 0;
            background: rgba(255, 255, 255, .9);
            cursor: pointer;
            transition: width .25s, background .25s;
        }

        .hs-dot.on {
            width: 38px;
            background: var(--primary);
        }

        .hs-side {
            display: grid;
            grid-template-rows: 1fr 1fr;
            gap: 18px;
            min-height: 0;
        }

        .hs-side a,
        .hs-side div.ph {
            display: block;
            border-radius: 10px;
            overflow: hidden;
            min-height: 0;
            background: #E5F2EF;
        }

        .hs-side img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 900px) {
            .home-wrap {
                padding: 12px 0 4px;
            }

            .hs {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .hs-slider {
                aspect-ratio: 2 / 1;
                border-radius: 6px;
            }

            .hs-dots {
                bottom: 10px;
                gap: 6px;
            }

            .hs-dot {
                width: 8px;
                height: 8px;
            }

            .hs-dot.on {
                width: 30px;
            }

            .hs-side {
                display: grid;
                grid-template-rows: none;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                align-items: start;
            }

            .hs-side a,
            .hs-side div.ph {
                aspect-ratio: auto;
                border-radius: 6px;
            }

            .hs-side img {
                height: auto;
                object-fit: initial;
            }
        }
    </style>

    <section class="hs">
        <div class="hs-slider" id="hs-slider">
            <div class="hs-track">
                @foreach ($slides as $s)
                    @php
                        $href = $link($s->url);
                        // 1st slide: load first and at high priority. 2nd slide: normal. Slides 3+: lazy.
                        $imgAttr = $loop->first
                            ? 'fetchpriority=high decoding=async'
                            : ($loop->iteration === 2 ? 'decoding=async' : 'loading=lazy decoding=async');
                    @endphp
                    <div class="hs-slide {{ $loop->first ? 'on' : '' }}">
                        @if ($href)
                            <a href="{{ $href }}" aria-label="{{ $s->name }}"><img src="{{ $s->image->url }}" alt="{{ $s->name }}"
                                    {!! $imgAttr !!}></a>
                        @else
                            <img src="{{ $s->image->url }}" alt="{{ $s->name }}" {!! $imgAttr !!}>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($slides->count() > 1)
                <div class="hs-dots">
                    @foreach ($slides as $s)
                        <button type="button" class="hs-dot {{ $loop->first ? 'on' : '' }}"
                            aria-label="Slide {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="hs-side">
            @foreach ([[$topUrl, $link($top?->url), 'Top'], [$bottomUrl, $link($bottom?->url), 'Bottom']] as [$img, $href, $alt])
                @if ($img)
                    @if ($href)
                        <a href="{{ $href }}"><img src="{{ $img }}" alt="{{ $alt }} banner"></a>
                    @else
                        <div class="ph"><img src="{{ $img }}" alt="{{ $alt }} banner"></div>
                    @endif
                @else
                    <div class="ph"></div>
                @endif
            @endforeach
        </div>
    </section>

    <script>
        (function () {
            var root = document.getElementById('hs-slider');
            var slides = root.querySelectorAll('.hs-slide'), dots = root.querySelectorAll('.hs-dot');

            if (slides.length < 2) { return; }

            var i = 0, timer, busy = false, DELAY = 3000, SPEED = 700;

            function go(n) {
                n = (n + slides.length) % slides.length;
                if (busy || n === i) { return; }
                busy = true;

                var cur = slides[i], next = slides[n];

                // the next slide waits on the right (no animation yet)
                next.classList.remove('anim', 'out', 'on');
                void next.offsetWidth;

                // current goes out to the left, next comes in from the right
                cur.classList.add('anim');
                next.classList.add('anim');
                cur.classList.remove('on');
                cur.classList.add('out');
                next.classList.add('on');

                dots[i].classList.remove('on');
                dots[n].classList.add('on');
                i = n;

                setTimeout(function () {
                    cur.classList.remove('anim', 'out');
                    next.classList.remove('anim');
                    busy = false;
                }, SPEED + 50);
            }

            function play() { clearInterval(timer); timer = setInterval(function () { go(i + 1); }, DELAY); }

            dots.forEach(function (d, n) { d.addEventListener('click', function () { go(n); play(); }); });
            root.addEventListener('mouseenter', function () { clearInterval(timer); });
            root.addEventListener('mouseleave', play);

            var x0 = null;
            root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
            root.addEventListener('touchend', function (e) {
                if (x0 === null) { return; }
                var dx = e.changedTouches[0].clientX - x0;
                if (Math.abs(dx) > 40) { go(i + (dx < 0 ? 1 : -1)); play(); }
                x0 = null;
            });

            play();
        })();
    </script>
@endif