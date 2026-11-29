@if ($installOptions->isNotEmpty())
    <style>
        .pi-box { background: #EAF4F1; border-radius: 10px; padding: 12px 14px 14px; }
        .pi-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
        .pi-title { font: 600 15.5px Inter, sans-serif; color: var(--text); }
        .pi-title small { font-weight: 400; color: var(--muted); font-size: 13px; }

        .pi-arrows { display: flex; gap: 8px; }
        .pi-arrows button { width: 28px; height: 28px; border-radius: 50%; border: 1.5px solid var(--primary); background: #fff; color: var(--primary);
            display: grid; place-items: center; cursor: pointer; padding: 0; transition: .15s; }
        .pi-arrows button:last-child { background: var(--primary); color: #fff; }
        .pi-arrows button:disabled { border-color: #C4C9CF; background: #fff; color: #C4C9CF; cursor: not-allowed; }
        .pi-arrows svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }

        .pi-track { display: flex; gap: 10px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; -webkit-overflow-scrolling: touch; padding: 2px; }
        .pi-track::-webkit-scrollbar { display: none; }

        .pi-card { flex: 0 0 min(270px, 78%); scroll-snap-align: start; display: flex; align-items: center; gap: 12px; text-align: left;
            background: #fff; border: 1.5px solid transparent; border-radius: 8px; padding: 14px 14px; cursor: pointer; transition: border-color .15s, background .15s; }
        .pi-card:hover { border-color: var(--primary); }
        .pi-card.on { border-color: var(--primary); background: #F1FAF8; }

        .pi-radio { flex: none; width: 20px; height: 20px; border-radius: 50%; border: 2px solid #C4C9CF; background: #fff; display: grid; place-items: center; transition: border-color .15s; }
        .pi-radio::after { content: ''; width: 10px; height: 10px; border-radius: 50%; background: var(--primary); transform: scale(0); transition: transform .15s; }
        .pi-card.on .pi-radio { border-color: var(--primary); }
        .pi-card.on .pi-radio::after { transform: scale(1); }

        .pi-txt { min-width: 0; display: flex; flex-direction: column; gap: 2px; }
        .pi-txt b { font: 800 22px 'Plus Jakarta Sans', sans-serif; color: var(--primary); line-height: 1.15; }
        .pi-txt span { font: 500 14px/1.35 Inter, sans-serif; color: var(--text); }

        .pi-total { margin-top: 16px; }
        .pi-total > span { display: block; font: 600 15.5px Inter, sans-serif; color: var(--text); }
        .pi-total > b { display: block; margin-top: 2px; font: 800 32px 'Plus Jakarta Sans', sans-serif; color: var(--primary); line-height: 1.2; }
        .pi-note { margin-top: 2px; font: 400 13px Inter, sans-serif; color: var(--muted); }
        .pi-note[hidden] { display: none; }

        @media (max-width: 560px) {
            .pi-box { padding: 10px 10px 12px; }
            .pi-title { font-size: 14px; }
            .pi-title small { font-size: 12px; }
            .pi-arrows button { width: 26px; height: 26px; }
            .pi-card { flex-basis: 76%; gap: 10px; padding: 12px; }
            .pi-radio { width: 18px; height: 18px; }
            .pi-radio::after { width: 8px; height: 8px; }
            .pi-txt b { font-size: 19px; }
            .pi-txt span { font-size: 13px; }
            .pi-total { margin-top: 12px; }
            .pi-total > span { font-size: 14px; }
            .pi-total > b { font-size: 26px; }
            .pi-note { font-size: 12px; }
        }
    </style>

    <div class="pd-row pd-inst" id="pd-inst">
        <div class="pi-box">
            <div class="pi-head">
                <span class="pi-title">Installation <small>(optional)</small></span>
                <span class="pi-arrows" id="pi-arrows">
                    <button type="button" id="pi-prev" aria-label="Previous"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6" /></svg></button>
                    <button type="button" id="pi-next" aria-label="Next"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6" /></svg></button>
                </span>
            </div>

            <div class="pi-track" id="pi-track">
                @foreach ($installOptions as $o)
                    <button type="button" class="pi-card" data-id="{{ $o['id'] }}" data-charge="{{ $o['charge'] }}" aria-pressed="false">
                        <span class="pi-radio"></span>
                        <span class="pi-txt">
                            <b>{{ $o['charge'] > 0 ? '৳' . number_format($o['charge']) : 'Free' }}</b>
                            <span>{{ $o['name'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="pi-total">
            <span>Final total :</span>
            <b id="pi-final">৳0</b>
            <div class="pi-note" id="pi-note" hidden></div>
        </div>
    </div>

    <script>
        (function () {
            var cards = document.querySelectorAll('.pi-card');
            var track = document.getElementById('pi-track');
            var nav = document.getElementById('pi-arrows');
            var prev = document.getElementById('pi-prev');
            var next = document.getElementById('pi-next');
            var finalEl = document.getElementById('pi-final');
            var noteEl = document.getElementById('pi-note');
            var priceEl = document.getElementById('pd-price');
            var qtyEl = document.getElementById('pd-qty');
            var charge = 0;

            window.pdInstallation = null;

            function money(n) { return '৳' + Math.round(n).toLocaleString('en-US'); }

            function unit() {
                var n = parseInt((priceEl ? priceEl.textContent : '').replace(/[^\d]/g, ''), 10);
                return isNaN(n) ? 0 : n;
            }

            function qty() {
                var q = parseInt(qtyEl ? qtyEl.value : 1, 10);
                return (isNaN(q) || q < 1) ? 1 : q;
            }

            function paint() {
                var p = unit(), q = qty();

                finalEl.textContent = money((p + charge) * q);

                if (window.pdInstallation) {
                    noteEl.textContent = q > 1
                        ? '(' + money(p) + ' + ' + money(charge) + ' installation) × ' + q
                        : money(p) + ' + ' + money(charge) + ' installation';
                    noteEl.hidden = false;
                } else {
                    noteEl.hidden = true;
                }
            }

            // Tap an option to choose it, tap it again to remove it.
            cards.forEach(function (c) {
                c.addEventListener('click', function () {
                    var wasOn = c.classList.contains('on');

                    cards.forEach(function (x) { x.classList.remove('on'); x.setAttribute('aria-pressed', 'false'); });

                    if (wasOn) {
                        window.pdInstallation = null;
                        charge = 0;
                    } else {
                        c.classList.add('on');
                        c.setAttribute('aria-pressed', 'true');
                        window.pdInstallation = parseInt(c.dataset.id, 10);
                        charge = parseFloat(c.dataset.charge) || 0;
                    }

                    paint();
                });
            });

            // Arrows only when the cards do not fit.
            function arrows() {
                nav.style.display = 'flex';
                var overflow = track.scrollWidth > track.clientWidth + 2;
                nav.style.display = overflow ? 'flex' : 'none';
                prev.disabled = track.scrollLeft <= 1;
                next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
            }

            prev.addEventListener('click', function () { track.scrollBy({ left: -track.clientWidth * 0.8, behavior: 'smooth' }); });
            next.addEventListener('click', function () { track.scrollBy({ left: track.clientWidth * 0.8, behavior: 'smooth' }); });
            track.addEventListener('scroll', arrows);
            window.addEventListener('resize', arrows);
            window.addEventListener('load', arrows);

            // Follow the price (colour or variation change) and the quantity box.
            if (priceEl) {
                new MutationObserver(paint).observe(priceEl, { childList: true, characterData: true, subtree: true });
            }
            if (qtyEl) {
                qtyEl.addEventListener('input', paint);
                qtyEl.addEventListener('change', paint);
            }
            ['pd-plus', 'pd-minus'].forEach(function (id) {
                var b = document.getElementById(id);
                if (b) b.addEventListener('click', function () { setTimeout(paint, 0); });
            });

            arrows();
            paint();
        })();
    </script>
@endif