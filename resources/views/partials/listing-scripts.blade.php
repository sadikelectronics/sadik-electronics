<div class="od-toast" id="od-toast"></div>

<script>
    (function () {
        var CSRF = '{{ csrf_token() }}';
        var toast = document.getElementById('od-toast'), tt;

        function say(msg) {
            toast.textContent = msg;
            toast.classList.add('show');
            clearTimeout(tt);
            tt = setTimeout(function () { toast.classList.remove('show'); }, 2000);
        }

        function send(url, body) {
            return fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify(body)
            }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, status: r.status, j: j }; });
            });
        }

        document.querySelectorAll('.js-add').forEach(function (btn) {
            btn.addEventListener('click', function () {
                send('{{ route('cart.add') }}', { product_id: parseInt(btn.dataset.product, 10), variation_id: null, quantity: 1 }).then(function (res) {
                    if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                    if (!res.ok) { say((res.j && res.j.message) || 'Could not add to cart'); return; }
                    document.querySelectorAll('[data-cart-count]').forEach(function (el) {
                        if (res.j && res.j.count !== undefined) { el.textContent = res.j.count; }
                    });
                    if (window.trk) {
                        trk.addToCart([{ id: btn.dataset.product, name: btn.dataset.name || '', price: btn.dataset.price, qty: 1 }]);
                    }
                    say('Added to cart');
                });
            });
        });

        document.querySelectorAll('.js-wish').forEach(function (btn) {
            btn.addEventListener('click', function () {
                send('{{ route('wishlist.toggle') }}', { product_id: parseInt(btn.dataset.product, 10) }).then(function (res) {
                    if (res.j && res.j.login) { window.location.href = res.j.login; return; }
                    if (!res.ok) { say((res.j && res.j.message) || 'Could not update wishlist'); return; }
                    var on = btn.classList.toggle('on');
                    btn.querySelector('svg').setAttribute('fill', on ? 'currentColor' : 'none');
                    say(on ? 'Added to wishlist' : 'Removed from wishlist');
                });
            });
        });
    })();
</script>