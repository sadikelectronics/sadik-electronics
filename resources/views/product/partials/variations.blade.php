@if (! empty($optionGroups))
    @php
        $defaultRow = collect($variationRows)->firstWhere('id', $defaultVariationId) ?? $variationRows[0];
    @endphp

    <style>
        .pv-row { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; }
        .pv-row > b { font: 600 17px Inter, sans-serif; min-width: 64px; }
        .pv-list { display: flex; flex-wrap: wrap; gap: 12px; }

        .pv-swatch { position: relative; width: 32px; height: 32px; border-radius: 50%; border: 1px solid var(--border); background: #fff; padding: 3px; cursor: pointer; transition: border-color .15s, box-shadow .15s; }
        .pv-swatch span { display: block; width: 100%; height: 100%; border-radius: 50%; border: 1px solid rgba(0,0,0,.12); }
        .pv-swatch:hover { border-color: var(--primary); }
        .pv-swatch.on { border-color: var(--primary); box-shadow: 0 0 0 2px color-mix(in srgb, var(--primary) 25%, transparent); }
        .pv-swatch::after { content: attr(data-name); position: absolute; bottom: calc(100% + 10px); left: 50%; transform: translateX(-50%); background: #0B0B0B; color: #fff; padding: 5px 11px; border-radius: 6px; font: 500 13px Inter, sans-serif; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity .12s; z-index: 30; }
        .pv-swatch:hover::after { opacity: 1; }

        .pv-opt { border: 1.5px solid var(--border); background: #fff; color: var(--text); border-radius: 8px; padding: 9px 18px; font: 600 15px Inter, sans-serif; cursor: pointer; transition: .15s; }
        .pv-opt:hover { border-color: var(--primary); }
        .pv-opt.on { border-color: var(--primary); background: #E7F5F2; color: var(--primary); }
    </style>

    @foreach ($optionGroups as $group)
        <div class="pd-row pv-row" data-group="{{ $group['label'] }}">
            <b>{{ $group['label'] }}:</b>
            <div class="pv-list">
                @foreach ($group['options'] as $option)
                    @if ($group['type'] === 'color')
                        <button type="button" class="pv-swatch" data-group="{{ $group['label'] }}" data-value="{{ $option['value'] }}" data-name="{{ $option['value'] }}" aria-label="{{ $option['value'] }}">
                            <span style="background: {{ $option['code'] }}"></span>
                        </button>
                    @else
                        <button type="button" class="pv-opt" data-group="{{ $group['label'] }}" data-value="{{ $option['value'] }}">{{ $option['value'] }}</button>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach

    <script>
        (function () {
            var rows = @json($variationRows);
            var selected = {};
            var buttons = document.querySelectorAll('.pv-swatch, .pv-opt');

            function money(n) { return '৳' + Math.round(n).toLocaleString('en-US'); }

            function matches(row, sel) {
                return Object.keys(sel).every(function (g) { return row.combo[g] === sel[g]; });
            }

            function currentRow() {
                return rows.filter(function (r) { return matches(r, selected); })[0] || null;
            }

            function paintButtons() {
                buttons.forEach(function (b) {
                    b.classList.toggle('on', selected[b.dataset.group] === b.dataset.value);
                });
            }

            function ensure(id, cls, parent, tag) {
                var el = document.getElementById(id);
                if (!el) {
                    el = document.createElement(tag || 'span');
                    el.id = id;
                    el.className = cls;
                    parent.appendChild(el);
                }
                return el;
            }

            function apply(row, swapImage) {
                var left = document.querySelector('.pd-price-left');
                var priceRow = document.querySelector('.pd-price-row');

                document.getElementById('pd-price').textContent = money(row.price);

                var old = document.getElementById('pd-old');
                var off = document.getElementById('pd-off');

                if (row.onSale) {
                    var stockEl = document.getElementById('pd-stock');
                    if (!old) { old = document.createElement('span'); old.id = 'pd-old'; old.className = 'pd-old'; left.insertBefore(old, stockEl); }
                    if (!off) { off = document.createElement('span'); off.id = 'pd-off'; off.className = 'pd-chip off'; left.insertBefore(off, stockEl); }
                    old.textContent = money(row.regular);
                    off.textContent = '-' + row.discount + '% OFF';
                    old.style.display = ''; off.style.display = '';
                } else {
                    if (old) old.style.display = 'none';
                    if (off) off.style.display = 'none';
                }

                var stock = document.getElementById('pd-stock');
                stock.className = 'pd-chip ' + (row.inStock ? 'in' : 'out');
                stock.textContent = row.inStock ? 'In Stock' : 'Out of Stock';

                var pts = document.getElementById('pd-points');
                if (!pts && row.points > 0) { pts = ensure('pd-points', 'pd-points', priceRow, 'div'); }
                if (pts) {
                    pts.textContent = 'Earn ' + row.points.toLocaleString('en-US') + ' Reward Points';
                    pts.style.display = row.points > 0 ? '' : 'none';
                }

                document.getElementById('pd-add').disabled = !row.inStock;
                document.getElementById('pd-buy').disabled = !row.inStock;

                window.pdVariationId = row.id;

                if (swapImage && row.image && window.pdSetImage) { window.pdSetImage(row.image); }
            }

            function choose(group, value) {
                // All variations that have the clicked option.
                var candidates = rows.filter(function (r) { return r.combo[group] === value; });
                if (!candidates.length) return;

                // Prefer the one that keeps the most of the other current choices.
                var best = candidates[0], bestScore = -1;
                candidates.forEach(function (r) {
                    var score = Object.keys(selected).filter(function (g) { return g !== group && r.combo[g] === selected[g]; }).length;
                    if (score > bestScore) { best = r; bestScore = score; }
                });

                selected = Object.assign({}, best.combo);
                paintButtons();
                apply(best, true);
            }

            buttons.forEach(function (b) {
                b.addEventListener('click', function () { choose(b.dataset.group, b.dataset.value); });
            });

            // Start on the default variation (the gallery image stays as it is).
            var start = rows.filter(function (r) { return r.id === {{ (int) $defaultRow['id'] }}; })[0] || rows[0];
            selected = Object.assign({}, start.combo);
            paintButtons();
            apply(start, false);
        })();
    </script>
@endif