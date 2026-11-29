@extends('account.layout')
@section('title', ($page->seo_title ?: $page->title) . ' — Sadik Electronics')

@push('styles')
    @if ($page->seo_description)
        <meta name="description" content="{{ $page->seo_description }}">
    @endif
    <style>
        .pg-title {
            margin: 0 0 20px;
            font-size: 22px;
            color: var(--primary);
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .prose {
            line-height: 1.75;
            font-size: 16px;
        }

        .prose h2 {
            font-size: 21px;
            margin: 26px 0 10px;
            color: var(--secondary);
        }

        .prose h3 {
            font-size: 18px;
            margin: 20px 0 8px;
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
    </style>
@endpush

@section('account')
    <h2 class="pg-title">{{ $page->title }}</h2>
    <div class="prose">{!! $page->content !!}</div>
@endsection