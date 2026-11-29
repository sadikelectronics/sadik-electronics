@php
    $hex = fn($v) => is_string($v) && preg_match('/^#[0-9a-fA-F]{3,8}$/', $v) ? $v : null;
    $p = $hex($site->primary_color);
    $s = $hex($site->secondary_color);
    $a = $hex($site->accent_color);

    // Page values (pages set these with @section), falling back to Site Setting
    $clean = fn($v) => trim(html_entity_decode(strip_tags((string) $v), ENT_QUOTES));

    $seoTitle = $clean($__env->yieldContent('title')) ?: ($site->meta_title ?: $site->site_name);
    $seoDesc = $clean($__env->yieldContent('meta_description')) ?: $clean($site->meta_description);
    $seoDesc = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $seoDesc), 300, '');

    // Canonical = current URL without the query string; keep ?page=N for page 2+
    $canonical = url()->current();
    if ((int) request('page') > 1) {
        $canonical .= '?page=' . (int) request('page');
    }

    // Pages that should not appear in Google
    $noindex = $__env->yieldContent('robots') === 'noindex'
        || request()->is('cart*', 'checkout*', 'account*', 'login', 'register', 'search*', 'wishlist*', 'password*');

    // Share image: page image, else site logo
    $ogImage = $clean($__env->yieldContent('og_image'));
    if (! $ogImage) {
        $ogImage = method_exists($site, 'logoUrl') ? $site->logoUrl() : ($site->footerLogoUrl() ?? null);
    }
    if ($ogImage && ! preg_match('#^https?://#', $ogImage)) {
        $ogImage = url($ogImage);
    }

    $ogType = $clean($__env->yieldContent('og_type')) ?: 'website';
@endphp

@if ($favicon = $site->faviconUrl())
    <link rel="icon" href="{{ $favicon }}">
@endif

@if ($seoDesc)
    <meta name="description" content="{{ $seoDesc }}">
@endif

<meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large' }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Open Graph / Twitter (link previews on Facebook, WhatsApp, LinkedIn, X) --}}
<meta property="og:site_name" content="{{ $site->site_name }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $seoTitle }}">
@if ($seoDesc)
    <meta property="og:description" content="{{ $seoDesc }}">
@endif
<meta property="og:url" content="{{ $canonical }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif
<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $seoTitle }}">
@if ($seoDesc)
    <meta name="twitter:description" content="{{ $seoDesc }}">
@endif
@if ($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}">
@endif

<meta name="theme-color" content="{{ $p ?: '#0F766E' }}">

@stack('seo')

@if ($p || $s || $a)
    <style>
        :root {
            @if ($p) --primary: {{ $p }}; @endif
            @if ($s) --secondary: {{ $s }}; @endif
            @if ($a) --accent: {{ $a }}; @endif
        }
    </style>
@endif
