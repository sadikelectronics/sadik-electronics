<script>
    (function () {
        var form = document.getElementById('cf');

        form.querySelectorAll('input[name="brand[]"]').forEach(function (c) {
            c.addEventListener('change', function () { form.requestSubmit(); });
        });

        form.addEventListener('submit', function () {
            var box = document.getElementById('pf');

            if (!box) { return; }

            var mn = document.getElementById('pf-min'), mx = document.getElementById('pf-max');

            if (parseInt(mn.value, 10) <= parseInt(box.dataset.min, 10)) { mn.disabled = true; }
            if (parseInt(mx.value, 10) >= parseInt(box.dataset.max, 10)) { mx.disabled = true; }
        });

        var pf = document.getElementById('pf');

        if (pf) {
            var MIN = parseInt(pf.dataset.min, 10), MAX = parseInt(pf.dataset.max, 10);
            var nMin = document.getElementById('pf-min'), nMax = document.getElementById('pf-max');
            var rMin = document.getElementById('pf-r-min'), rMax = document.getElementById('pf-r-max');
            var fill = document.getElementById('pf-fill'), label = document.getElementById('pf-label');
            var fmt = function (n) { return '৳' + Number(n).toLocaleString('en-US'); };

            function paint() {
                var a = parseInt(rMin.value, 10), b = parseInt(rMax.value, 10);

                fill.style.left = ((a - MIN) / (MAX - MIN) * 100) + '%';
                fill.style.right = (100 - (b - MIN) / (MAX - MIN) * 100) + '%';
                label.textContent = 'Price: ' + fmt(a) + ' - ' + fmt(b);
            }

            function fromRange(which) {
                var a = parseInt(rMin.value, 10), b = parseInt(rMax.value, 10);

                if (a > b) {
                    if (which === 'min') { rMin.value = b; a = b; } else { rMax.value = a; b = a; }
                }

                nMin.value = a;
                nMax.value = b;
                paint();
            }

            function fromNumber() {
                var a = Math.max(MIN, Math.min(MAX, parseInt(nMin.value, 10) || MIN));
                var b = Math.max(MIN, Math.min(MAX, parseInt(nMax.value, 10) || MAX));

                if (a > b) { var t = a; a = b; b = t; }

                nMin.value = a; nMax.value = b; rMin.value = a; rMax.value = b;
                paint();
                form.requestSubmit();
            }

            rMin.addEventListener('input', function () { fromRange('min'); });
            rMax.addEventListener('input', function () { fromRange('max'); });
            rMin.addEventListener('change', function () { form.requestSubmit(); });
            rMax.addEventListener('change', function () { form.requestSubmit(); });
            nMin.addEventListener('change', fromNumber);
            nMax.addEventListener('change', fromNumber);

            paint();
        }

        // "Find a brand" box
        var find = document.getElementById('pf-find');

        if (find) {
            find.addEventListener('input', function () {
                var t = find.value.trim().toLowerCase();

                document.querySelectorAll('.pf-brand').forEach(function (l) {
                    l.style.display = l.textContent.toLowerCase().indexOf(t) === -1 ? 'none' : '';
                });
            });
        }

        // Mobile drawer
        var side = document.getElementById('cp-side'), veil = document.getElementById('cp-veil'), open = document.getElementById('cp-open');

        function toggle(on) { side.classList.toggle('open', on); veil.classList.toggle('open', on); }

        if (open) { open.addEventListener('click', function () { toggle(true); }); }
        veil.addEventListener('click', function () { toggle(false); });
    })();
</script>