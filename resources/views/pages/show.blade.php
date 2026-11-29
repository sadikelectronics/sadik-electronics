@extends('layouts.store')
@section('title', ($page->seo_title ?: $page->title) . ' — Sadik Electronics')

@push('styles')
    @if ($page->seo_description)
        <meta name="description" content="{{ $page->seo_description }}">
    @endif
    <style>
        .page-wrap {
            max-width: 920px;
            margin: 32px auto;
        }

        .page-wrap .card {
            padding: 36px 40px;
        }

        .page-wrap h1 {
            margin: 0 0 22px;
            font-size: 30px;
            color: var(--secondary);
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .prose {
            line-height: 1.75;
            font-size: 16px;
        }

        .prose h2 {
            font-size: 22px;
            margin: 28px 0 10px;
            color: var(--secondary);
        }

        .prose h3 {
            font-size: 18px;
            margin: 22px 0 8px;
            color: var(--secondary);
        }

        .prose p {
            margin: 0 0 14px;
        }

        .prose ul,
        .prose ol {
            margin: 0 0 14px 22px;
            padding: 0;
        }

        .prose li {
            margin-bottom: 6px;
        }

        .prose a {
            text-decoration: underline;
        }

        .prose img {
            max-width: 100%;
            height: auto;
            border-radius: var(--radius);
        }

        .prose table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
        }

        .prose th,
        .prose td {
            border: 1px solid var(--border);
            padding: 9px 12px;
            text-align: left;
        }

        .prose th {
            background: var(--bg);
        }

        .prose blockquote {
            border-left: 4px solid var(--primary);
            margin: 16px 0;
            padding: 4px 16px;
            color: var(--muted);
        }

        @media (max-width: 640px) {
            .page-wrap .card {
                padding: 22px 18px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-wrap">
        <div class="card">
            <h1>{{ $page->title }}</h1>
            <div class="prose">{!! $page->content !!}</div>
        </div>
    </div>
@endsection