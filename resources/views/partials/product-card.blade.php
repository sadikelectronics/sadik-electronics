@php
        // Price
        $regular = (float) $p->regular_price;
        $sale = $p->sale_price !== null ? (float) $p->sale_price : null;

        // Variable products: take the cheapest variation when the product itself has no price
        if ($regular <= 0 && $p->relationLoaded('variations') && $p->variations->count()) {
            $regular = (float) $p->variations->min('regular_price');
            $minSale = $p->variations->filter(fn($v) => $v->sale_price !== null && $v->sale_price > 0)->min('sale_price');
            $sale = $minSale !== null ? (float) $minSale : null;
        }

        $onSale = $sale !== null && $sale > 0 && $sale < $regular;
        $price = $onSale ? $sale : $regular;
        $percent = $onSale && $regular > 0 ? (int) round(($regular - $sale) / $regular * 100) : 0;

        // Image (small WebP copy when it exists, see App\Support\ImageVariants)
        $first = is_array($p->gallery ?? null) ? ($p->gallery[0] ?? null) : null;
        $img = is_numeric($first)
            ? (isset($media[$first]) ? \App\Support\ImageVariants::url($media[$first], 600) : null)
            : (is_string($first) && $first !== '' ? $first : null);

        // Second photo, shown on hover. Uses $media when the page already loaded it, otherwise one small lookup.
        $second = is_array($p->gallery ?? null) ? ($p->gallery[1] ?? null) : null;
        if (is_array($second)) {
            $second = $second['id'] ?? null;
        }
        $img2 = null;
        if (is_numeric($second)) {
        $img2 = \App\Support\ImageVariants::url($media[$second] ?? \Awcodes\Curator\Models\Media::find($second), 600);
    } elseif (is_string($second) && $second !== '') {
        $img2 = $second;
    }
    if ($img2 === $img) {
        $img2 = null;
    }
        // Rating
        $reviews = $p->relationLoaded('reviews') ? $p->reviews : collect();
        $avg = (float) $reviews->avg('rating');
        $count = $reviews->count();

        $out = str_contains(strtolower((string) ($p->stock_status ?? '')), 'out');
        $hasVariations = $p->relationLoaded('variations') && $p->variations->count() > 0;
        $url = route('product.show', $p->slug);
        $wished = in_array($p->id, $wishedIds ?? [], true);
@endphp

@once
    <style>
        .pc-img {
            position: relative;
            overflow: hidden;
        }

        .pc-img .pc-img2 {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            max-height: none;
            object-fit: contain;
            background: #fff;
            opacity: 0;
            pointer-events: none;
            will-change: opacity;
            transition: opacity .6s ease-in-out !important;
        }

        .pc {
            box-shadow: 0 0 0 1px #ffffff;
        }

        /* hover only on devices that have a mouse */
        @media (hover: hover) {
            .pc {
                transition: box-shadow .35s ease;
            }

            .pc:hover {
                box-shadow: 0 0 0 .5px rgba(15, 118, 110, .5), 0 6px 18px rgba(15, 118, 110, .12);
            }

            .pc:hover .pc-img.has-alt .pc-img2 {
                opacity: 1;
            }
        }
    </style>
@endonce

<div class="pc">
    <div class="pc-top">
        @if ($percent > 0)
            <span class="pc-badge">-{{ $percent }}%</span>
        @else
            <span></span>
        @endif

        <span class="pc-icons">
            @if ($hasVariations)
                <a class="pc-ic" href="{{ $url }}" title="Select options" aria-label="Select options">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6" />
                    </svg>
                </a>
            @else
                <button type="button" class="pc-ic js-add" data-product="{{ $p->id }}" data-name="{{ $p->name }}"
                    data-price="{{ $price }}" title="Add to cart" aria-label="Add to cart" @disabled($out)>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6" />
                    </svg>
                </button>
            @endif

            <button type="button" class="pc-ic js-wish {{ $wished ? 'on' : '' }}" data-product="{{ $p->id }}"
                title="Wishlist" aria-label="Wishlist">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $wished ? 'currentColor' : 'none' }}"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z" />
                </svg>
            </button>
        </span>
    </div>

    <a class="pc-img {{ $img && $img2 ? 'has-alt' : '' }}" href="{{ $url }}">
        @if ($img)
            <img class="pc-img1" src="{{ $img }}" alt="{{ $p->name }}" loading="lazy" decoding="async" width="300"
                height="300">
        @endif
        @if ($img && $img2)
            <img class="pc-img2" src="{{ $img2 }}" alt="" aria-hidden="true" decoding="async" width="300" height="300">
        @endif
    </a>

    <a class="pc-name" href="{{ $url }}">{{ $p->name }}</a>

    <div class="pc-price">
        <b>৳ {{ number_format($price) }}</b>
        @if ($onSale)
            <s>৳ {{ number_format($regular) }}</s>
        @endif
    </div>

    <div class="pc-rate">
        <span class="stars" style="--v: {{ min(5, max(0, round($avg * 2) / 2)) }}">★★★★★</span>
        <span>({{ $count }})</span>
        @if ($out)
            <em class="pc-out">Out of stock</em>
        @endif
    </div>
</div>
