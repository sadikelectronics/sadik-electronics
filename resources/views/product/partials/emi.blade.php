@if (!empty($emiBanks))
    <style>
        /* ---------- strip under the price ---------- */
        .emi-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .emi-t {
            font: 700 16px 'Plus Jakarta Sans', sans-serif;
            color: var(--secondary);
        }

        .emi-s {
            font: 400 14.5px Inter, sans-serif;
            color: #4B5563;
            margin-top: 2px;
        }

        .emi-s b {
            color: var(--primary);
            font-weight: 800;
        }

        .emi-open {
            border: 1.5px solid var(--primary);
            background: #fff;
            color: var(--primary);
            border-radius: 6px;
            padding: 10px 18px;
            font: 600 14.5px Inter, sans-serif;
            cursor: pointer;
            transition: .15s;
            white-space: nowrap;
        }

        .emi-open:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ---------- pop-up ---------- */
        .emi-modal {
            position: fixed;
            inset: 0;
            z-index: 400;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .emi-modal[hidden] {
            display: none;
        }

        .emi-back {
            position: absolute;
            inset: 0;
            background: rgba(17, 24, 39, .55);
        }

        .emi-sheet {
            position: relative;
            width: min(920px, 100%);
            height: min(640px, 86vh);
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .3);
        }

        .emi-head {
            flex: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
        }

        .emi-h {
            font: 700 22px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .emi-x {
            flex: none;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: #EEF2F1;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            color: #374151;
        }

        .emi-x:hover {
            background: var(--primary);
            color: #fff;
        }

        .emi-body {
            flex: 1;
            min-height: 0;
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
        }

        .emi-left {
            overflow-y: auto;
            padding: 12px;
            border-right: 1px solid var(--border);
            background: #FAFCFB;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .emi-right {
            overflow-y: auto;
            padding: 20px 24px 24px;
        }

        .emi-bank {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 8px 10px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            text-align: left;
            cursor: pointer;
            font: 500 15.5px/1.3 Inter, sans-serif;
            color: var(--text);
            transition: background .15s;
        }

        .emi-bank:hover {
            background: #E9F1EF;
        }

        .emi-bank.on {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
        }

        .emi-lg {
            flex: none;
            width: 44px;
            height: 44px;
            border-radius: 6px;
            background: #fff;
            border: 1px solid var(--border);
            display: grid;
            place-items: center;
            overflow: hidden;
            font: 700 17px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .emi-lg img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .emi-bn {
            font: 700 24px 'Plus Jakarta Sans', sans-serif;
            color: var(--secondary);
        }

        .emi-bs {
            font: 400 14px Inter, sans-serif;
            color: var(--muted);
            margin: 4px 0 14px;
        }

        .emi-bs b {
            color: var(--text);
        }

        .emi-acc {
            border-top: 1px solid var(--border);
        }

        .emi-acc:last-of-type {
            border-bottom: 1px solid var(--border);
        }

        .emi-ah {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            padding: 15px 0;
            border: 0;
            background: none;
            cursor: pointer;
            text-align: left;
        }

        .emi-ah:hover .emi-am {
            color: var(--primary);
        }

        .emi-am {
            font: 700 17px 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .emi-af {
            font: 400 13px Inter, sans-serif;
            color: var(--muted);
            margin-top: 2px;
        }

        .emi-ar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: none;
        }

        .emi-pm {
            font: 800 19px 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
            white-space: nowrap;
        }

        .emi-pm small {
            font: 500 12.5px Inter, sans-serif;
            color: var(--muted);
        }

        .emi-ch {
            width: 18px;
            height: 18px;
            stroke: #6B7280;
            fill: none;
            stroke-width: 2.2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .2s;
            flex: none;
        }

        .emi-acc.open .emi-ch {
            transform: rotate(180deg);
        }

        .emi-ad {
            display: none;
            margin: 0 0 14px;
            padding: 12px 14px;
            background: #F7FAF9;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .emi-acc.open .emi-ad {
            display: block;
        }

        .emi-dr {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 5px 0;
            font: 400 14px Inter, sans-serif;
            color: #4B5563;
        }

        .emi-dr b {
            color: var(--text);
            font-weight: 600;
        }

        .emi-dr.tot {
            border-top: 1px dashed var(--border);
            margin-top: 4px;
            padding-top: 9px;
        }

        .emi-dr.tot span,
        .emi-dr.tot b {
            color: var(--secondary);
            font-weight: 700;
        }

        .emi-note {
            margin-top: 14px;
            font: 400 12.5px/1.5 Inter, sans-serif;
            color: var(--muted);
        }

        /* ---------- tablet ---------- */
        @media (max-width: 760px) {
            .emi-body {
                grid-template-columns: 210px minmax(0, 1fr);
            }

            .emi-bank {
                font-size: 14px;
                gap: 10px;
            }

            .emi-lg {
                width: 38px;
                height: 38px;
            }

            .emi-right {
                padding: 16px 18px 20px;
            }

            .emi-bn {
                font-size: 20px;
            }
        }

        /* ---------- mobile ---------- */
        @media (max-width: 560px) {

            /* strip: text left, button right */
            .emi-row {
                flex-wrap: nowrap;
                gap: 10px;
            }

            .emi-row>div:first-child {
                flex: 1;
                min-width: 0;
            }

            .emi-t {
                font-size: 15px;
            }

            .emi-s {
                font-size: 12.5px;
                line-height: 1.45;
            }

            .emi-b {
                display: block;
            }

            .emi-dot {
                display: none;
            }

            .emi-open {
                flex: none;
                padding: 9px 14px;
                font-size: 13px;
                background: var(--primary);
                color: #fff;
            }

            .emi-open:hover {
                background: var(--secondary);
            }

            /* pop-up card with space on both sides */
            .emi-modal {
                padding: 14px;
            }

            .emi-sheet {
                height: min(600px, 80vh);
                border-radius: 14px;
            }

            .emi-head {
                padding: 12px 14px;
            }

            .emi-h {
                font-size: 17px;
            }

            .emi-x {
                width: 30px;
                height: 30px;
                font-size: 19px;
            }

            /* bank column: slim, small logo, name under it */
            .emi-body {
                grid-template-columns: 88px minmax(0, 1fr);
            }

            .emi-left {
                padding: 8px 6px;
                gap: 4px;
                scrollbar-width: none;
            }

            .emi-left::-webkit-scrollbar {
                display: none;
            }

            .emi-bank {
                flex-direction: column;
                justify-content: flex-start;
                gap: 5px;
                padding: 8px 3px;
                text-align: center;
                font-size: 10.5px;
                line-height: 1.25;
                border-radius: 8px;
            }

            .emi-bank.on {
                font-weight: 700;
            }

            .emi-lg {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                font-size: 15px;
            }

            /* plans: one card per plan */
            .emi-right {
                padding: 12px 10px 16px;
                scrollbar-width: thin;
            }

            .emi-bn {
                font-size: 16px;
                line-height: 1.25;
            }

            .emi-bs {
                font-size: 12px;
                margin: 3px 0 10px;
            }

            .emi-acc,
            .emi-acc:last-of-type {
                border: 1px solid var(--border);
                border-radius: 10px;
                margin-bottom: 8px;
                padding: 0 12px;
                background: #fff;
            }

            .emi-acc.open {
                border-color: var(--primary);
            }

            .emi-ah {
                padding: 11px 0;
                gap: 8px;
            }

            .emi-am {
                font-size: 14px;
            }

            .emi-af {
                font-size: 11px;
            }

            .emi-ar {
                gap: 6px;
            }

            .emi-pm {
                font-size: 15px;
                line-height: 1.2;
            }

            .emi-pm small {
                display: block;
                font-size: 10px;
                text-align: right;
            }

            .emi-ch {
                width: 15px;
                height: 15px;
            }

            .emi-ad {
                padding: 8px 10px;
                margin: 0 0 11px;
            }

            .emi-dr {
                font-size: 12px;
                padding: 3px 0;
            }

            .emi-note {
                font-size: 10.5px;
                margin-top: 10px;
            }
        }
    </style>

    <div class="pd-row emi-row" id="emi-row">
        <div>
            <div class="emi-t">EMI available</div>
            <div class="emi-s">From <b id="emi-from">৳0</b>/month<span class="emi-dot"> · </span><span
                    class="emi-b">{{ count($emiBanks) }}
                    {{ \Illuminate\Support\Str::plural('bank', count($emiBanks)) }}</span></div>
        </div>
        <button type="button" class="emi-open" id="emi-open">View EMI plans</button>
    </div>

    <div class="emi-modal" id="emi-modal" hidden role="dialog" aria-modal="true" aria-labelledby="emi-title">
        <div class="emi-back" data-emi-close></div>
        <div class="emi-sheet">
            <div class="emi-head">
                <div class="emi-h" id="emi-title">EMI Options</div>
                <button type="button" class="emi-x" data-emi-close aria-label="Close">×</button>
            </div>
            <div class="emi-body">
                <div class="emi-left" id="emi-banks"></div>
                <div class="emi-right">
                    <div class="emi-bn" id="emi-bank-name"></div>
                    <div class="emi-bs">Product price <b id="emi-price">৳0</b></div>
                    <div id="emi-list"></div>
                    <div class="emi-note">Amounts are estimates. The bank's own terms and fees apply to the final
                        installment.</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var banks = @json($emiBanks);
            var priceEl = document.getElementById('pd-price');
            var row = document.getElementById('emi-row');
            var modal = document.getElementById('emi-modal');
            var fromEl = document.getElementById('emi-from');
            var priceOut = document.getElementById('emi-price');
            var bankName = document.getElementById('emi-bank-name');
            var banksEl = document.getElementById('emi-banks');
            var listEl = document.getElementById('emi-list');
            var active = 0;

            // Keep the pop-up outside the product card so it always covers the whole screen.
            document.body.appendChild(modal);

            function money(n) { return '৳' + Math.round(n).toLocaleString('en-US'); }
            function pct(n) { return String(parseFloat(n)); }

            function price() {
                var n = parseInt((priceEl ? priceEl.textContent : '').replace(/[^\d]/g, ''), 10);
                return isNaN(n) ? 0 : n;
            }

            function total(p, plan) { return p * (1 + plan.rate / 100); }
            function monthly(p, plan) { return Math.ceil(total(p, plan) / Math.max(1, plan.months)); }

            function el(tag, cls, text) {
                var e = document.createElement(tag);
                if (cls) e.className = cls;
                if (text !== undefined) e.textContent = text;
                return e;
            }

            function renderBanks() {
                banksEl.innerHTML = '';

                banks.forEach(function (b, i) {
                    var btn = el('button', 'emi-bank' + (i === active ? ' on' : ''));
                    btn.type = 'button';

                    var lg = el('span', 'emi-lg');
                    if (b.logo) {
                        var im = document.createElement('img');
                        im.src = b.logo; im.alt = '';
                        lg.appendChild(im);
                    } else {
                        lg.textContent = (b.name || '?').charAt(0).toUpperCase();
                    }

                    btn.appendChild(lg);
                    btn.appendChild(el('span', 'emi-bk', b.name));

                    btn.addEventListener('click', function () {
                        active = i;
                        renderBanks();
                        renderList();
                        document.querySelector('.emi-right').scrollTop = 0;
                    });

                    banksEl.appendChild(btn);
                });
            }

            function detail(label, value, cls) {
                var d = el('div', 'emi-dr' + (cls ? ' ' + cls : ''));
                d.appendChild(el('span', '', label));
                d.appendChild(el('b', '', value));
                return d;
            }

            function renderList() {
                var p = price();
                var bank = banks[active];

                priceOut.textContent = money(p);
                bankName.textContent = bank.name;
                listEl.innerHTML = '';

                bank.plans.forEach(function (plan) {
                    var t = total(p, plan);
                    var fee = t - p;

                    var acc = el('div', 'emi-acc');

                    var head = el('button', 'emi-ah');
                    head.type = 'button';
                    head.setAttribute('aria-expanded', 'false');

                    var left = el('div');
                    left.appendChild(el('div', 'emi-am', plan.months + ' months'));
                    left.appendChild(el('div', 'emi-af', plan.rate > 0 ? 'Convenience fee ' + pct(plan.rate) + '%' : 'No convenience fee'));

                    var right = el('div', 'emi-ar');
                    var pm = el('div', 'emi-pm', money(monthly(p, plan)));
                    pm.appendChild(el('small', '', '/month'));
                    right.appendChild(pm);

                    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    svg.setAttribute('viewBox', '0 0 24 24');
                    svg.setAttribute('class', 'emi-ch');
                    var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    path.setAttribute('d', 'm6 9 6 6 6-6');
                    svg.appendChild(path);
                    right.appendChild(svg);

                    head.appendChild(left);
                    head.appendChild(right);

                    var det = el('div', 'emi-ad');
                    det.appendChild(detail('Product price', money(p)));
                    det.appendChild(detail(plan.rate > 0 ? 'Convenience fee (' + pct(plan.rate) + '%)' : 'Convenience fee', money(fee)));
                    det.appendChild(detail('Total payable', money(t), 'tot'));
                    det.appendChild(detail(plan.months + ' monthly payments of', money(monthly(p, plan))));

                    head.addEventListener('click', function () {
                        var open = acc.classList.toggle('open');
                        head.setAttribute('aria-expanded', open ? 'true' : 'false');
                    });

                    acc.appendChild(head);
                    acc.appendChild(det);
                    listEl.appendChild(acc);
                });
            }

            function refresh() {
                var p = price(), best = null;

                banks.forEach(function (b) {
                    b.plans.forEach(function (pl) {
                        var v = monthly(p, pl);
                        if (best === null || v < best) best = v;
                    });
                });

                row.style.display = p > 0 ? '' : 'none';
                fromEl.textContent = money(best || 0);

                if (!modal.hidden) renderList();
            }

            function open() { renderBanks(); renderList(); modal.hidden = false; document.body.style.overflow = 'hidden'; }
            function close() { modal.hidden = true; document.body.style.overflow = ''; }

            document.getElementById('emi-open').addEventListener('click', open);
            modal.querySelectorAll('[data-emi-close]').forEach(function (e) { e.addEventListener('click', close); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });

            // The variation picker rewrites the price text, so follow it.
            if (priceEl) {
                new MutationObserver(refresh).observe(priceEl, { childList: true, characterData: true, subtree: true });
            }

            refresh();
        })();
    </script>
@endif