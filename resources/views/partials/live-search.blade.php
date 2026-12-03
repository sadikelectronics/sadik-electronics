<style>
    .ls-panel {
        position: fixed;
        z-index: 200;
        display: none;
        background: #F3F4F6;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 14px 32px rgba(0, 0, 0, .2);
        overflow: hidden;
    }

    .ls-panel.open {
        display: block;
    }

    .ls-tabs {
        display: flex;
        gap: 10px;
        padding: 12px 34px;
    }

    .ls-tab {
        border: 0;
        border-radius: 6px;
        background: #fff;
        color: var(--text);
        padding: 14px 40px;
        font: 600 14px Inter, sans-serif;
        cursor: pointer;
    }

    .ls-tab.on {
        background: var(--primary);
        color: #fff;
    }

    .ls-list {
        background: #fff;
        max-height: min(560px, 60vh);
        overflow-y: auto;
    }

    .ls-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 18px;
        border-bottom: 1px solid #F1F1F1;
        color: var(--text);
        text-decoration: none;
    }

    .ls-item:hover {
        background: var(--bg);
    }

    .ls-item img {
        width: 56px;
        height: 56px;
        object-fit: contain;
        flex: none;
        background: #fff;
    }

    .ls-ph {
        width: 56px;
        height: 56px;
        flex: none;
    }

    .ls-name {
        font: 400 15px/1.4 Inter, sans-serif;
    }

    .ls-price {
        margin-top: 2px;
        font: 700 18px 'Plus Jakarta Sans', sans-serif;
        color: var(--primary);
    }

    .ls-price s {
        margin-left: 8px;
        font: 400 14px Inter, sans-serif;
        color: var(--muted);
    }

    .ls-msg {
        padding: 22px;
        text-align: center;
        color: var(--muted);
        font: 400 14px Inter, sans-serif;
    }

    .ls-all {
        display: block;
        background: var(--primary);
        color: #fff;
        text-align: center;
        padding: 15px;
        font: 600 14px Inter, sans-serif;
        text-decoration: none;
    }

    .ls-all:hover {
        background: var(--secondary);
    }

    @media (max-width: 700px) {
        .ls-tabs {
            padding: 10px 12px;
        }

        .ls-tab {
            padding: 12px 22px;
        }
    }
</style>

<div class="ls-panel" id="ls-panel" role="listbox">
    <div class="ls-tabs">
        <button type="button" class="ls-tab on" data-tab="products">Products</button>
        <button type="button" class="ls-tab" data-tab="categories">Categories</button>
    </div>
    <div class="ls-list" id="ls-list"></div>
    <a class="ls-all" id="ls-all" href="#">See all results</a>
</div>

<script>
    (function () {
        var input = document.querySelector('input[name="q"], input[type="search"], header input[placeholder^="Search"]');

        if (!input) { return; }

        var SEARCH = '{{ route('search') }}', SUGGEST = '{{ route('search.suggest') }}';
        var form = input.closest('form');
        var anchor = form || input;
        var panel = document.getElementById('ls-panel'), list = document.getElementById('ls-list'), all = document.getElementById('ls-all');
        var tabs = panel.querySelectorAll('.ls-tab');
        var tab = 'products', data = { products: [], categories: [] }, timer, last = '', ctl;

        input.setAttribute('autocomplete', 'off');
        document.body.appendChild(panel);

        // Search always goes to the results page
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var q = input.value.trim();

                if (q) { window.location.href = SEARCH + '?q=' + encodeURIComponent(q); }
            });
        }

        function place() {
            var r = anchor.getBoundingClientRect();

            panel.style.left = r.left + 'px';
            panel.style.top = r.bottom + 'px';
            panel.style.width = r.width + 'px';
        }

        function money(n) { return '৳ ' + Number(n).toLocaleString('en-US'); }

        function render(loading) {
            list.innerHTML = '';

            if (loading) {
                list.innerHTML = '<div class="ls-msg">Searching…</div>';
                return;
            }

            var rows = data[tab];

            if (!rows.length) {
                list.innerHTML = '<div class="ls-msg">No ' + tab + ' found.</div>';
                return;
            }

            rows.forEach(function (r) {
                var a = document.createElement('a');
                a.className = 'ls-item';
                a.href = r.url;

                if (r.image) {
                    var img = document.createElement('img');
                    img.src = r.image; img.alt = ''; img.loading = 'lazy';
                    a.appendChild(img);
                } else {
                    var ph = document.createElement('span');
                    ph.className = 'ls-ph';
                    a.appendChild(ph);
                }

                var box = document.createElement('div');
                var name = document.createElement('div');
                name.className = 'ls-name notranslate';
                name.setAttribute('translate', 'no');
                name.textContent = r.name;
                box.appendChild(name);

                if (tab === 'products') {
                    var p = document.createElement('div');
                    p.className = 'ls-price';
                    p.textContent = money(r.price);

                    if (r.regular) {
                        var s = document.createElement('s');
                        s.textContent = money(r.regular);
                        p.appendChild(s);
                    }

                    box.appendChild(p);
                }

                a.appendChild(box);
                list.appendChild(a);
            });
        }

        function open() { place(); panel.classList.add('open'); }
        function close() { panel.classList.remove('open'); }

        function fetchSuggest(q) {
            if (ctl) { ctl.abort(); }
            ctl = new AbortController();
            render(true);
            open();

            fetch(SUGGEST + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' }, signal: ctl.signal })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    data = j;

                    if (!j.products.length && j.categories.length) { setTab('categories'); } else { render(false); }
                })
                .catch(function (e) { if (e.name !== 'AbortError') { list.innerHTML = '<div class="ls-msg">Could not load results.</div>'; } });
        }

        function setTab(t) {
            tab = t;
            tabs.forEach(function (b) { b.classList.toggle('on', b.dataset.tab === t); });
            render(false);
        }

        tabs.forEach(function (b) { b.addEventListener('click', function () { setTab(b.dataset.tab); }); });

        input.addEventListener('input', function () {
            var q = input.value.trim();

            clearTimeout(timer);
            all.href = SEARCH + '?q=' + encodeURIComponent(q);

            if (q.length < 2) { close(); last = ''; return; }
            if (q === last) { open(); return; }

            timer = setTimeout(function () { last = q; fetchSuggest(q); }, 250);
        });

        input.addEventListener('focus', function () {
            if (input.value.trim().length >= 2 && list.children.length) { open(); }
        });

        document.addEventListener('click', function (e) {
            if (!panel.contains(e.target) && !anchor.contains(e.target)) { close(); }
        });

        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { close(); } });
        window.addEventListener('resize', function () { if (panel.classList.contains('open')) { place(); } });
        window.addEventListener('scroll', function () { if (panel.classList.contains('open')) { place(); } }, { passive: true });
    })();
</script>
