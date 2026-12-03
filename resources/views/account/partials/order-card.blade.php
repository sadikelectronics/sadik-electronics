@php
use App\Support\CustomerOrderStatus as S;
$status = S::value($order);
@endphp

<div class="order-card">
    <div class="order-head">
        <div>
            <span class="order-no">Order No: <a
                    href="{{ route('account.orders.show', $order->code) }}">{{ $order->code }}</a></span>
            <small>{{ $order->created_at->format('d M Y') }}</small>
        </div>
        <span class="badge {{ S::tone($order) }}">{{ S::label($order) }}</span>
    </div>

    @foreach ($order->items as $item)
        @php $image = $products->get($item->product_id)?->mainImage()?->url; @endphp
        <div class="o-item">
            <div class="thumb">
                @if ($image) <img src="{{ $image }}" alt=""> @else {!! $placeholder !!} @endif
            </div>
            <div class="o-info">
                <h3 class="o-name notranslate" translate="no">{{ $item->product_name }}</h3>
                @if ($item->variation_label)
                <div class="o-var">{{ $item->variation_label }}</div> @endif
                <div class="o-price">৳{{ number_format((float) $item->unit_price) }}</div>
                <div class="o-qty">Qty: {{ $item->quantity }}</div>
                </div>
                @if (in_array($status, ['delivered', 'cancelled'], true))
                    <div class="o-actions">
                        <button type="button" class="o-btn dark" disabled title="Coming soon">Buy Again</button>
                        @if ($status === 'delivered' && $item->product_id)
                            @if (in_array($item->id, $reviewed, true))
                                <button type="button" class="o-btn" disabled>Reviewed ✓</button>
                            @else
                                <button type="button" class="o-btn write" data-item="{{ $item->id }}" data-name="{{ $item->product_name }}"
                                    onclick="openReview(this.dataset)">Write Review</button>
                            @endif
                        @endif
                    </div>
                @endif
                </div>
    @endforeach
                </div>