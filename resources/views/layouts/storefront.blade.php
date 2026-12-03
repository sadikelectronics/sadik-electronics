<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sadik Electronics')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
        rel="stylesheet">
    @if (app()->getLocale() === 'bn')
        <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            html[lang="bn"] body,
            html[lang="bn"] body :where(h1, h2, h3, h4, p, a, span, div, li, td, th, label, button, input, select, textarea) {
                font-family: 'Hind Siliguri', Inter, system-ui, sans-serif !important;
            }
        </style>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header style="background:#fff; border-bottom:1px solid var(--color-border);">
        <div class="container" style="display:flex; align-items:center; min-height:4rem;">
            <a href="{{ route('home') }}"
                style="display:flex; align-items:center; gap:.6rem; text-decoration:none; color:var(--color-secondary); font-family:var(--font-heading); font-weight:700; font-size:1.25rem;">
                <img src="{{ asset('images/logo-mark.svg') }}" alt="" style="width:2.25rem; height:2.25rem;">
                <span>Sadik Electronics</span>
            </a>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer
        style="border-top:1px solid var(--color-border); margin-top:4rem; padding:1.5rem 0; font-size:var(--text-small);">
        <div class="container">&copy; {{ date('Y') }} Sadik Electronics</div>
    </footer>
</body>

</html>
