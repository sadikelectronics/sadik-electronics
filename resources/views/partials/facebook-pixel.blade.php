@php
$fbId = trim((string) \App\Models\SiteSetting::current()->facebook_pixel_id);
@endphp

@if ($fbId !== '' && preg_match('/^[0-9]{10,20}$/', $fbId))
    <script>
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

            !function (f, b, e, v, n, t, s) {
                if (f.fbq) return; n = f.fbq = function () {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                }; if (!f._fbq) f._fbq = n;
                n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = [];
                f.__later(function () {
                    t = b.createElement(e); t.async = !0;
                    t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s);
                });
            }(window,
                document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            @if (auth('customer')->check())
                fbq('init', '{{ $fbId }}', { external_id: '{{ auth('customer')->id() }}' });
            @else
                fbq('init', '{{ $fbId }}');
            @endif
            fbq('track', 'PageView');
        </script>
@endif