@extends('layouts.store')
@section('title', $seo->meta_title ?: \App\Models\SiteSetting::current()->site_name)

@if (filled($seo->meta_description))
    @push('styles')
        <meta name="description" content="{{ $seo->meta_description }}">
        <meta property="og:title" content="{{ $seo->meta_title ?: \App\Models\SiteSetting::current()->site_name }}">
        <meta property="og:description" content="{{ $seo->meta_description }}">
    @endpush
@endif

{{-- Shop details for Google (name, logo, address, contact, social pages) --}}
@push('styles')
    @php
        $orgSite = \App\Models\SiteSetting::current();

        $org = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'ElectronicsStore',
            'name' => $orgSite->site_name,
            'url' => url('/'),
            'logo' => $orgSite->logoUrl(),
            'image' => $orgSite->logoUrl(),
            'telephone' => $orgSite->firstPhone(),
            'email' => $orgSite->getAttribute('email'),
            'address' => filled($orgSite->getAttribute('address')) ? [
                '@type' => 'PostalAddress',
                'streetAddress' => trim((string) $orgSite->getAttribute('address')),
                'addressCountry' => 'BD',
            ] : null,
            'sameAs' => collect($orgSite->socials())->pluck('url')
                ->filter(fn($u) => preg_match('#^https?://[^/]+\.[^/]+/.+#i', (string) $u))
                ->values()->all() ?: null,
        ]);

        $webSite = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $orgSite->site_name,
            'url' => url('/'),
        ];

        $ldFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG;
    @endphp
    <script type="application/ld+json">{!! json_encode($org, $ldFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($webSite, $ldFlags) !!}</script>
@endpush

@section('content')
    <div class="home-wrap">
        @include('home.hero')

        @if ($sections->where('type', 'products')->isNotEmpty())
            @include('partials.listing-styles')
        @endif

        @foreach ($sections as $s)
            @include('home.section-' . $s->type, ['s' => $s])
        @endforeach

        @include('home.seo')
    </div>

    @if ($sections->where('type', 'products')->isNotEmpty())
        @include('partials.listing-scripts')
    @endif
@endsection