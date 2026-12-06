@php
$gaId = trim((string) \App\Models\SiteSetting::current()->google_analytics_id);
@endphp

@if ($gaId !== '' && preg_match('/^G-[A-Za-z0-9]+$/', $gaId))
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');

        window.__later = window.__later || (function () {
            var q = [], fired = false;
            function flush() { if (fired) return; fired = true; q.forEach(function (f) { f(); }); q = []; }
            ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach(function (e) {
                addEventListener(e, flush, { once: true, passive: true });
            });
            addEventListener('load', function () { setTimeout(flush, 4000); });
            var api = function (fn) { fired ? fn() : q.push(fn); };
            api.flush = flush;
            return api;
        })();

        window.__later(function () {
            var s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id={{ $gaId }}';
            document.head.appendChild(s);
        });
    </script>
@endif