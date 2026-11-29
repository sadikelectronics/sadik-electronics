@extends('layouts.store')

@section('title', 'Page not found')
@section('robots', 'noindex')

@push('styles')
    <style>
        .nf {
            max-width: 560px;
            margin: 56px auto;
            padding: 0 16px;
            text-align: center;
        }

        .nf-code {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 88px;
            font-weight: 800;
            line-height: 1;
            color: var(--primary, #0F766E);
        }

        .nf h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 24px;
            margin: 12px 0 8px;
            color: #1F2937;
        }

        .nf p {
            color: #6B7280;
            margin: 0 0 22px;
        }

        .nf-search {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
        }

        .nf-search input {
            flex: 1;
            min-width: 0;
            height: 44px;
            padding: 0 14px;
            border: 1px solid #D6E3E0;
            border-radius: 6px;
            font: inherit;
            background: #fff;
        }

        .nf-search input:focus {
            outline: 2px solid var(--primary, #0F766E);
            outline-offset: 1px;
        }

        .nf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 44px;
            padding: 0 20px;
            border: 0;
            border-radius: 6px;
            background: var(--primary, #0F766E);
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .nf-btn.alt {
            background: #fff;
            color: var(--primary, #0F766E);
            border: 1px solid #D6E3E0;
        }

        .nf-links {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        @media (max-width: 760px) {
            .nf {
                margin: 32px auto;
            }

            .nf-code {
                font-size: 64px;
            }

            .nf h1 {
                font-size: 20px;
            }

            .nf-links .nf-btn {
                flex: 1 1 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="nf">
        <div class="nf-code">404</div>
        <h1>We can't find that page</h1>
        <p>The link may be old or mistyped. Try searching for what you need.</p>

        <form class="nf-search" action="{{ url('/search') }}" method="GET">
            <input type="search" name="q" placeholder="Search products…" aria-label="Search products">
            <button class="nf-btn" type="submit">Search</button>
        </form>

        <div class="nf-links">
            <a class="nf-btn alt" href="{{ url('/') }}">Back to home</a>
            <a class="nf-btn alt" href="{{ url('/offers') }}">View offers</a>
        </div>
    </div>
@endsection