@php
    $gaId = trim((string) \App\Models\SiteSetting::current()->google_analytics_id);
@endphp

@if ($gaId !== '' && preg_match('/^G-[A-Za-z0-9]+$/', $gaId))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');
    </script>
@endif