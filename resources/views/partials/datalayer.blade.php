<script>
    // Google-style data layer. Other scripts push events with: dl.push(eventName, ecommerceObject, extraFields)
    window.dataLayer = window.dataLayer || [];

    window.dl = {
        push: function (event, ecommerce, extra) {
            try {
                // Clear the previous ecommerce object first, so old product data never carries over.
                if (ecommerce) { window.dataLayer.push({ ecommerce: null }); }

                var obj = { event: event };
                if (extra) { for (var k in extra) { obj[k] = extra[k]; } }
                if (ecommerce) { obj.ecommerce = ecommerce; }

                window.dataLayer.push(obj);
            } catch (e) { }
        }
    };
</script>
<script>
(function () {
    if (!window.dl) return;

    // ---- page_view (every page) ----
    window.dl.push('page_view', null, {
        page_title: document.title,
        page_location: location.href,
        page_path: location.pathname
    });

    // ---- scroll depth (25 / 50 / 75 / 100, once each per page load) ----
    var marks = [25, 50, 75, 100], fired = {}, ticking = false;

    function check() {
        ticking = false;
        var doc = document.documentElement;
        var total = Math.max(doc.scrollHeight, document.body.scrollHeight);
        var view = window.innerHeight;
        if (total <= view + 20) return; // page not scrollable
        var pct = ((window.pageYOffset || doc.scrollTop) + view) / total * 100;
        marks.forEach(function (m) {
            if (pct >= m - 0.5 && !fired[m]) {
                fired[m] = true;
                window.dl.push('scroll_depth', null, {
                    percent_scrolled: m,
                    page_path: location.pathname
                });
            }
        });
    }

    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; requestAnimationFrame(check); }
    }, { passive: true });
})();
</script>