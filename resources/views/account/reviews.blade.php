@extends('account.layout')
@section('title', 'My Reviews — Sadik Electronics')

@push('styles')
    <style>
        .rv-title {
            margin: 0 0 6px;
            font-size: 22px;
            color: var(--primary);
        }

        .rv-sub {
            color: var(--muted);
            font-size: 14px;
            margin: 0 0 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .rv-card {
            display: flex;
            gap: 18px;
            padding: 18px;
            margin-bottom: 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            transition: box-shadow .15s, border-color .15s;
        }

        .rv-card:hover {
            border-color: color-mix(in srgb, var(--primary) 45%, var(--border));
            box-shadow: 0 4px 16px rgba(15, 118, 110, .08);
        }

        .rv-thumb {
            width: 92px;
            height: 92px;
            flex-shrink: 0;
            border-radius: 8px;
            background: #F3F4F6;
            display: grid;
            place-items: center;
            overflow: hidden;
        }

        .rv-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .rv-thumb svg {
            width: 34px;
            height: 34px;
            stroke: #C4C9CF;
            fill: none;
            stroke-width: 1.6;
        }

        .rv-main {
            flex: 1;
            min-width: 0;
        }

        .rv-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .rv-product {
            margin: 0;
            font: 600 16px 'Plus Jakarta Sans', sans-serif;
            color: var(--secondary);
            line-height: 1.4;
        }

        .rv-pill {
            flex-shrink: 0;
            border-radius: 99px;
            padding: 4px 12px;
            font: 600 12px Inter, sans-serif;
        }

        .rv-pill.green {
            background: #DCFCE7;
            color: #166534;
        }

        .rv-pill.amber {
            background: #FEF3C7;
            color: #92400E;
        }

        .rv-pill.red {
            background: #FEE2E2;
            color: #991B1B;
        }

        .rv-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 8px 0 10px;
        }

        .rv-stars {
            display: inline-flex;
            gap: 2px;
        }

        .rv-stars svg {
            width: 18px;
            height: 18px;
            fill: #E5E7EB;
            stroke: #E5E7EB;
            stroke-width: 1;
            stroke-linejoin: round;
        }

        .rv-stars svg.on {
            fill: #F59E0B;
            stroke: #F59E0B;
        }

        .rv-date {
            background: #F1F5F4;
            color: var(--muted);
            border-radius: 99px;
            padding: 3px 12px;
            font-size: 12.5px;
            white-space: nowrap;
        }

        .rv-comment {
            margin: 0;
            color: var(--text);
            font-size: 15px;
            line-height: 1.65;
            white-space: pre-line;
            word-break: break-word;
        }

        .rv-photos {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .rv-photos img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border);
            display: block;
        }

        .rv-empty {
            text-align: center;
            color: var(--muted);
            padding: 50px 10px;
            border: 1px dashed var(--border);
            border-radius: 10px;
        }

        .rv-empty a {
            color: var(--primary);
            font-weight: 600;
        }

        .rv-more-wrap {
            text-align: center;
            margin: 22px 0 6px;
        }

        .rv-more {
            border: 1.5px solid var(--primary);
            background: #fff;
            color: var(--primary);
            border-radius: 99px;
            padding: 10px 34px;
            font: 600 14px Inter, sans-serif;
            cursor: pointer;
        }

        .rv-more:hover {
            background: var(--primary);
            color: #fff;
        }

        .rv-more[disabled] {
            opacity: .6;
            cursor: wait;
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .rv-title {
                font-size: 19px;
                margin: 0 0 4px;
            }

            .rv-sub {
                font-size: 13px;
                margin: 0 0 12px;
                padding-bottom: 10px;
            }

            /* image on the left, details on the right */
            .rv-card {
                flex-direction: row;
                align-items: flex-start;
                gap: 12px;
                padding: 12px;
                margin-bottom: 10px;
            }

            .rv-thumb {
                width: 64px;
                height: 64px;
                border-radius: 6px;
            }

            .rv-thumb svg {
                width: 26px;
                height: 26px;
            }

            .rv-product {
                font-size: 14.5px;
                line-height: 1.35;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .rv-pill {
                padding: 3px 10px;
                font-size: 11px;
            }

            .rv-meta {
                gap: 8px;
                margin: 6px 0 8px;
                flex-wrap: wrap;
            }

            .rv-stars svg {
                width: 15px;
                height: 15px;
            }

            .rv-date {
                padding: 2px 10px;
                font-size: 11.5px;
            }

            .rv-comment {
                font-size: 14px;
                line-height: 1.55;
            }

            .rv-photos {
                gap: 6px;
                margin-top: 10px;
            }

            .rv-photos img {
                width: 52px;
                height: 52px;
            }

            .rv-empty {
                padding: 32px 12px;
                font-size: 14px;
            }

            .rv-more-wrap {
                margin: 16px 0 4px;
            }

            .rv-more {
                padding: 9px 28px;
                font-size: 13.5px;
            }
        }
    </style>
@endpush

@section('account')
    <h2 class="rv-title">My Reviews</h2>
    <p class="rv-sub">{{ $total }} {{ \Illuminate\Support\Str::plural('review', $total) }} written by you</p>

    <div id="rv-list">
        @include('account.partials.review-items', ['reviews' => $reviews, 'media' => $media])
    </div>

    @if ($total === 0)
        <div class="rv-empty">
            You haven't written any reviews yet.<br>
            Open <a href="{{ route('account.orders') }}">your orders</a> and review the products you received.
        </div>
    @endif

    @if ($reviews->hasMorePages())
        <div class="rv-more-wrap" id="rv-more-wrap">
            <button type="button" class="rv-more" id="rv-more" data-next="{{ $reviews->nextPageUrl() }}">Load more</button>
        </div>
    @endif

    <script>
        const rvMore = document.getElementById('rv-more');

        if (rvMore) {
            rvMore.addEventListener('click', async () => {
                const url = rvMore.dataset.next;
                if (!url) return;

                rvMore.disabled = true;
                rvMore.textContent = 'Loading…';

                try {
                    const res = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        credentials: 'same-origin',
                    });
                    if (!res.ok) throw new Error('Request failed');
                    const data = await res.json();

                    document.getElementById('rv-list').insertAdjacentHTML('beforeend', data.html);

                    if (data.next) {
                        rvMore.dataset.next = data.next;
                        rvMore.disabled = false;
                        rvMore.textContent = 'Load more';
                    } else {
                        document.getElementById('rv-more-wrap').remove();
                    }
                } catch (e) {
                    rvMore.disabled = false;
                    rvMore.textContent = 'Load more';
                    alert('Could not load more reviews. Please try again.');
                }
            });
        }
    </script>
@endsection