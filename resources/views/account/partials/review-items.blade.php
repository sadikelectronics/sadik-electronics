@foreach ($reviews as $review)
    @php
        $product = $review->product;
        $image = $product?->mainImage()?->url;
        $status = strtolower((string) $review->status);
        $statusMap = [
            'approved' => ['Published', 'green'],
            'pending' => ['Awaiting approval', 'amber'],
            'rejected' => ['Rejected', 'red'],
        ];
        [$statusLabel, $statusTone] = $statusMap[$status] ?? [ucfirst($status ?: 'Pending'), 'amber'];
    @endphp

    <article class="rv-card">
        <div class="rv-thumb">
            @if ($image)
                <img src="{{ $image }}" alt="">
            @else
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="9" cy="9" r="2" />
                    <path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21" />
                </svg>
            @endif
        </div>

        <div class="rv-main">
            <div class="rv-top">
                <h3 class="rv-product">{{ $product?->name ?? 'Product no longer available' }}</h3>
            </div>

            <div class="rv-meta">
                <span class="rv-stars" aria-label="{{ $review->rating }} out of 5">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="{{ $i <= $review->rating ? 'on' : '' }}" viewBox="0 0 24 24">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                    @endfor
                </span>
                <span class="rv-date">{{ $review->created_at->format('d M Y') }}</span>
            </div>

            <p class="rv-comment">{{ $review->comment }}</p>
        </div>
    </article>
@endforeach