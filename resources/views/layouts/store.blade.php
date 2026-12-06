<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $site->meta_title ?: $site->site_name)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
            rel="stylesheet">
    </noscript>
    @if (app()->getLocale() === 'bn')
        <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endif
    <style>
        :root {
            --primary: #0F766E;
            --secondary: #134E4A;
            --accent: #FF5722;
            --bg: #F7FAF9;
            --text: #1F2937;
            --border: #D6E3E0;
            --muted: #6B7280;
            --radius: 6px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main.container {
            flex: 1 0 auto;
            width: 100%;
        }

        h1,
        h2,
        h3,
        .brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Bangla mode: use a Bengali font everywhere */
        html[lang="bn"] body,
        html[lang="bn"] body :where(h1, h2, h3, h4, p, a, span, div, li, td, th, label, button, input, select, textarea) {
            font-family: 'Hind Siliguri', Inter, system-ui, sans-serif !important;
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        .container {
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            border: 0;
            border-radius: var(--radius);
            padding: 11px 18px;
            font: 600 15px Inter, sans-serif;
            cursor: pointer;
            width: 100%;
            text-align: center;
        }

        .btn:hover {
            background: var(--secondary);
        }

        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
        }

        .auth-wrap {
            max-width: 440px;
            margin: 48px auto;
        }

        .auth-wrap h1 {
            margin: 0 0 4px;
            font-size: 26px;
            color: var(--secondary);
        }

        .auth-wrap p.sub {
            margin: 0 0 22px;
            color: var(--muted);
            font-size: 14px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type=text],
        input[type=email],
        input[type=password],
        input[type=tel] {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font: 15px Inter, sans-serif;
            background: #fff;
            color: var(--text);
        }

        input:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .field {
            margin-bottom: 16px;
        }

        .error {
            color: #DC2626;
            font-size: 12.5px;
            margin-top: 5px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            margin-bottom: 18px;
        }

        .foot {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: var(--muted);
        }
    </style>

    {{-- Favicon, default meta description and theme colour overrides from Site Setting --}}
    @include('partials.site-head')
    @include('partials.datalayer')
    @include('partials.analytics')
    @include('partials.facebook-pixel')
    @include('partials.tracking')

    @stack('styles')
</head>

<body>
    @include('partials.header')

    <main class="container">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.live-search')
    @include('partials.chat-widget')
    @include('partials.auto-translate')
</body>

</html>
