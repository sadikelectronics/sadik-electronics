<style>
    .sa-box {
        background: #F7FAF9;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 16px !important;
        margin-top: 4px;
    }

    .sa-box[hidden] {
        display: none;
    }

    .sa-t {
        font: 700 17px 'Plus Jakarta Sans', sans-serif;
        color: var(--secondary);
    }

    .sa-s {
        font: 400 14px/1.5 Inter, sans-serif;
        color: #4B5563;
        margin: 4px 0 12px;
    }

    .sa-form {
        display: flex;
        gap: 10px;
    }

    .sa-form input {
        flex: 1;
        min-width: 0;
        height: 46px;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: #fff;
        font: 400 15px Inter, sans-serif;
    }

    .sa-form input:focus {
        outline: 2px solid var(--primary);
        outline-offset: 1px;
    }

    .sa-form button {
        flex: none;
        height: 46px;
        padding: 0 22px;
        border: 0;
        border-radius: 6px;
        background: var(--accent);
        color: #fff;
        font: 700 15px Inter, sans-serif;
        cursor: pointer;
    }

    .sa-form button:hover {
        filter: brightness(.92);
    }

    .sa-form button[disabled] {
        opacity: .6;
        cursor: wait;
    }

    .sa-msg {
        margin-top: 10px;
        font: 500 14px/1.45 Inter, sans-serif;
    }

    .sa-msg.ok {
        color: #0B5E56;
    }

    .sa-msg.err {
        color: #B91C1C;
    }

    @media (max-width: 560px) {
        .sa-box {
            padding: 14px !important;
            margin-top: 14px;
            margin-bottom: 18px;
        }

        .sa-t {
            font-size: 15.5px;
        }

        .sa-s {
            font-size: 13px;
            margin: 4px 0 12px;
        }

        .sa-form {
            flex-direction: column;
            gap: 10px;
        }

        .sa-form input {
            flex: none;
            width: 100%;
            height: 46px;
            font-size: 16px;
        }

        /* 16px stops iPhone zooming in on focus */
        .sa-form button {
            flex: none;
            width: 100%;
            height: 46px;
            font-size: 15px;
        }

        .sa-msg {
            font-size: 13px;
        }
    }
</style>

<div class="pd-row sa-box" id="sa-box" hidden>
    <div class="sa-t">Currently out of stock</div>
    <div class="sa-s">Leave your mobile number and we will let you know when it is back.</div>

    <form class="sa-form" id="sa-form" novalidate>
        <input type="tel" id="sa-contact" name="contact" placeholder="Mobile number (01XXXXXXXXX)" inputmode="tel"
            autocomplete="tel" maxlength="20" required>
        <button type="submit" id="sa-btn">Notify me</button>
    </form>

    <div class="sa-msg" id="sa-msg" role="status" aria-live="polite"></div>
</div>

<script>
    (function () {
        var box = document.getElementById('sa-box');
        var stock = document.getElementById('pd-stock');
        var form = document.getElementById('sa-form');
        var input = document.getElementById('sa-contact');
        var btn = document.getElementById('sa-btn');
        var msg = document.getElementById('sa-msg');

        // Show only while the product (or the chosen option) is out of stock.
        function sync() {
            var out = !!(stock && stock.classList.contains('out'));
            box.hidden = !out;
            if (!out) { msg.textContent = ''; msg.className = 'sa-msg'; }
        }

        if (stock) {
            new MutationObserver(sync).observe(stock, { attributes: true, attributeFilter: ['class'], childList: true, characterData: true, subtree: true });
        }
        sync();

        function say(text, ok) {
            msg.textContent = text;
            msg.className = 'sa-msg ' + (ok ? 'ok' : 'err');
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var contact = input.value.trim();
            if (!contact) { say('Please enter your mobile number.', false); return; }

            btn.disabled = true;
            say('', true);

            fetch('{{ route('stock-alert.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({
                    product_id: {{ $product->id }},
                    variation_id: window.pdVariationId || {{ $defaultVariationId ?? 'null' }},
                    contact: contact
                })
            })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                .then(function (res) {
                    if (res.ok) { input.value = ''; }
                    say((res.j && res.j.message) || (res.ok ? 'Thank you!' : 'Something went wrong. Try again.'), res.ok);
                })
                .catch(function () { say('Something went wrong. Try again.', false); })
                .then(function () { btn.disabled = false; });
        });
    })();
</script>