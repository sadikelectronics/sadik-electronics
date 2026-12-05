@extends('account.layout')
@section('title', 'Order ' . $order->code . ' — Sadik Electronics')

@push('styles')
    <style>
        .od-title {
            margin: 0 0 6px;
            font-size: 24px;
            color: var(--primary);
        }

        .od-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .od-top .no {
            color: var(--muted);
            font-size: 14px;
        }

        .od-top .no b {
            color: var(--primary);
            margin-left: 6px;
        }

        .od-meta {
            display: flex;
            gap: 18px;
            align-items: center;
            color: var(--muted);
            font-size: 14px;
        }

        .badge {
            border-radius: 99px;
            padding: 8px 22px;
            font: 600 14px Inter, sans-serif;
            color: #fff;
            white-space: nowrap;
        }

        .badge.red {
            background: #DC2626;
        }

        .badge.green {
            background: #16A34A;
        }

        .badge.amber {
            background: #D97706;
        }

        .badge.teal {
            background: var(--primary);
        }

        .od-sec {
            padding: 22px 0;
            border-bottom: 1px solid var(--border);
        }

        .od-sec h3 {
            margin: 0 0 16px;
            font-size: 18px;
        }

        .steps {
            display: flex;
            align-items: flex-start;
        }

        .step {
            flex: 1;
            min-width: 0;
            text-align: center;
            position: relative;
            font-size: 13px;
            font-weight: 500;
        }

        .step .ic {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #F1F3F2;
            border: 1px solid #D1D5DB;
            display: grid;
            place-items: center;
            margin: 0 auto 10px;
            position: relative;
            z-index: 1;
        }

        .step .ic svg {
            width: 28px;
            height: 28px;
            stroke: #6B7280;
            fill: none;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .step::before {
            content: '';
            position: absolute;
            top: 32px;
            left: -50%;
            width: 100%;
            height: 2px;
            background: #D1D5DB;
        }

        .step:first-child::before {
            display: none;
        }

        .step.done .ic {
            background: var(--primary);
            border-color: var(--primary);
        }

        .step.done .ic svg {
            stroke: #fff;
        }

        .step.done::before {
            background: var(--primary);
        }

        .step.done {
            color: var(--primary);
        }

        .p-box {
            display: flex;
            gap: 18px;
            align-items: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px;
        }

        .p-box+.p-box {
            margin-top: 12px;
        }

        .p-box>div:last-child {
            min-width: 0;
        }

        .thumb {
            width: 96px;
            height: 96px;
            border-radius: 6px;
            background: #F3F4F6;
            display: grid;
            place-items: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .thumb svg {
            width: 36px;
            height: 36px;
            stroke: #C4C9CF;
            fill: none;
            stroke-width: 1.6;
        }

        .p-name {
            font: 600 17px 'Plus Jakarta Sans', sans-serif;
            margin: 0 0 4px;
        }

        .p-sub {
            color: var(--muted);
            font-size: 14px;
        }

        .p-price {
            color: var(--primary);
            font: 700 20px 'Plus Jakarta Sans', sans-serif;
            margin: 4px 0;
        }

        .sum-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 7px 0;
            color: #4B5563;
        }

        .sum-head {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .sum-head h3 {
            margin: 0;
        }

        .sum-total {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            border-top: 1px solid var(--border);
            margin-top: 8px;
            padding-top: 14px;
            color: var(--primary);
            font: 800 22px 'Plus Jakarta Sans', sans-serif;
        }

        .reward {
            margin-top: 14px;
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 500;
        }

        .two {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 30px;
        }

        .pay-title {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .muted {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .back {
            display: inline-block;
            margin-bottom: 14px;
            font-size: 14px;
        }

        /* ---------- Cancel request ---------- */
        .claim-note {
            margin: 14px 0 0;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
        }

        .claim-note.ok {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
        }

        .claim-note.warn {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            color: #92400E;
        }

        .claim-note.bad {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }

        .claim-box summary {
            cursor: pointer;
            font-weight: 600;
            color: #DC2626;
        }

        .claim-box form {
            margin-top: 12px;
            display: grid;
            gap: 8px;
            max-width: 460px;
        }

        .claim-box label {
            font-size: 13px;
            color: var(--muted);
        }

        .claim-box select,
        .claim-box textarea {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font: inherit;
        }

        .claim-btn {
            justify-self: start;
            background: #DC2626;
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 9px 18px;
            font-weight: 600;
            cursor: pointer;
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .back {
                margin-bottom: 10px;
                font-size: 13.5px;
            }

            .od-title {
                font-size: 19px;
            }

            /* order number + status on one row, date / time underneath */
            .od-top {
                padding-bottom: 12px;
                gap: 8px;
            }

            .od-top .no {
                font-size: 13px;
            }

            .od-meta {
                width: 100%;
                gap: 10px;
                font-size: 12.5px;
                flex-wrap: wrap;
            }

            .od-meta .badge {
                order: -1;
                margin-right: auto;
            }

            .badge {
                padding: 5px 14px;
                font-size: 12px;
            }

            .od-sec {
                padding: 16px 0;
            }

            .od-sec h3 {
                font-size: 16px;
                margin: 0 0 12px;
            }

            /* delivery history: five compact steps */
            .step {
                font-size: 10.5px;
                line-height: 1.3;
                font-weight: 500;
            }

            .step .ic {
                width: 38px;
                height: 38px;
                margin-bottom: 6px;
            }

            .step .ic svg {
                width: 18px;
                height: 18px;
            }

            .step::before {
                top: 19px;
            }

            /* product card */
            .p-box {
                gap: 12px;
                padding: 12px;
                align-items: flex-start;
            }

            .thumb {
                width: 72px;
                height: 72px;
            }

            .thumb svg {
                width: 28px;
                height: 28px;
            }

            .p-name {
                font-size: 14px;
                line-height: 1.4;
            }

            .p-sub {
                font-size: 12.5px;
            }

            .p-price {
                font-size: 16px;
                margin: 2px 0;
            }

            /* summary */
            .sum-head {
                margin-bottom: 4px;
            }

            .sum-row {
                padding: 5px 0;
                font-size: 14px;
            }

            .sum-total {
                font-size: 18px;
                padding-top: 12px;
                margin-top: 6px;
            }

            .reward {
                padding: 9px 12px;
                font-size: 13px;
            }

            .pay-title {
                font-size: 14.5px;
            }

            .muted {
                font-size: 13px;
            }

            .two {
                grid-template-columns: minmax(0, 1fr);
                gap: 20px;
            }
        }
    </style>
@endpush

    @php
use App\Support\CustomerOrderStatus as S;

$status = S::value($order);
$reached = S::step($order);
$paid = $order->paidTotal();
$due = $order->dueTotal();
$ship = $order->shipping ?? [];

$placeholder = '<svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/></svg>';

$cart = '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>';
$pkgCheck = '<path d="m16 16 2 2 4-4"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/>';
$truck = '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>';

$steps = [
    ['Order Placed', $cart],
    ['Authorized', $pkgCheck],
    ['Processing for Delivery', $truck],
    ['In Delivery', $truck],
    ['Delivered', $pkgCheck],
];

$addressParts = collect([
    $ship['address_1'] ?? null,
    $ship['address_2'] ?? null,
    $order->shippingArea?->name,
    $order->shippingCity?->name,
])->filter()->implode(', ');

$claims = $order->claims()->latest()->get();
$cancelClaim = $claims->firstWhere('type', 'cancel');
    @endphp

    @section('account')
                        <a href="{{ route('account.orders') }}" class="back">← Back to My Orders</a>
                        <h2 class="od-title">Order Details</h2>

                        <div class="od-top">
                            <div class="no">Order No: <b>{{ $order->code }}</b></div>
                            <div class="od-meta">
                                <span>{{ $order->created_at->timezone('Asia/Dhaka')->format('d F Y') }}</span>
                                <span>{{ $order->created_at->timezone('Asia/Dhaka')->format('h:i A') }}</span>
                                <span class="badge {{ S::tone($order) }}">{{ S::label($order) }}</span>
                            </div>
                        </div>

                        <div class="od-sec">
                            <h3>History</h3>
                            <div class="steps">
                                @foreach ($steps as $i => [$label, $icon])
                                    <div class="step {{ $reached >= $i + 1 ? 'done' : '' }}">
                                        <div class="ic"><svg viewBox="0 0 24 24">{!! $icon !!}</svg></div>
                                        {{ $label }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Cancel request --}}
                        @if (session('claim_status'))
                            <div class="claim-note ok">{{ session('claim_status') }}</div>
                        @endif
                        @if (session('claim_error'))
                            <div class="claim-note bad">{{ session('claim_error') }}</div>
                        @endif

                        @if ($cancelClaim && $cancelClaim->status === 'pending')
                            <div class="claim-note warn">Cancel request sent on
                                {{ $cancelClaim->created_at->timezone('Asia/Dhaka')->format('d M Y') }} — waiting for review.
                            </div>
                        @elseif ($cancelClaim && $cancelClaim->status === 'rejected' && $status !== 'cancelled')
                            <div class="claim-note bad">Your cancel request was not approved.
                                @if ($cancelClaim->admin_note) Reason: {{ $cancelClaim->admin_note }} @endif
                            </div>
                        @endif

                        @if ($order->canRequestCancel())
                            <details class="od-sec claim-box" @if ($errors->claim->any()) open @endif>
                                <summary>Request to cancel this order</summary>
                                <form method="POST" action="{{ route('account.orders.cancel', $order->code) }}">
                                    @csrf
                                    <label>Reason</label>
                                    <select name="reason" required>
                                        <option value="">Choose a reason</option>
                                        @foreach (\App\Http\Controllers\CustomerClaimController::CANCEL_REASONS as $r)
                                            <option value="{{ $r }}" @selected(old('reason') === $r)>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                    <label>Details (optional)</label>
                                    <textarea name="details" rows="3" maxlength="1000">{{ old('details') }}</textarea>
                                    @if ($errors->claim->any())
                                        <div class="claim-note bad">{{ $errors->claim->first() }}</div>
                                    @endif
                                    <button type="submit" class="claim-btn">Send cancel request</button>
                                </form>
                            </details>
                        @endif

                        {{-- Return / warranty claims --}}
                        @php
        $itemClaims = $claims->where('type', '!=', 'cancel');
                        @endphp

                        @if ($itemClaims->isNotEmpty())
                            <div class="od-sec">
                                <h3>Your requests</h3>
                                @foreach ($itemClaims as $c)
                                    <div class="claim-note {{ $c->status === 'approved' ? 'ok' : ($c->status === 'rejected' ? 'bad' : 'warn') }}">
                                        <b>{{ $c->typeLabel() }}</b>
                                        @if ($c->item)
                                            — <span class="notranslate" translate="no">{{ $c->item->product_name }}</span>
                                        @endif
                                        · {{ $c->statusLabel() }}
                                        <div style="font-size:13px;margin-top:3px">{{ $c->reason }}</div>
                                        @if ($c->admin_note)
                                            <div style="font-size:13px;margin-top:3px"><b>Our reply:</b> {{ $c->admin_note }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($order->canClaim())
                            <details class="od-sec claim-box" @if ($errors->return->any()) open @endif>
                                <summary style="color:var(--primary)">Return / warranty / wrong item</summary>
                                <form method="POST" action="{{ route('account.orders.claim', $order->code) }}" enctype="multipart/form-data">
                                    @csrf
                                    <label>Product</label>
                                    <select name="order_item_id" required>
                                        <option value="">Choose the product</option>
                                        @foreach ($order->items as $it)
                                            <option value="{{ $it->id }}" @selected(old('order_item_id') == $it->id)>{{ $it->product_name }}</option>
                                        @endforeach
                                    </select>

                                    <label>What do you need?*</label>
                                    <select name="type" id="claimType" required>
                                        <option value="">Choose</option>
                                        <option value="return" @selected(old('type') === 'return')>Return</option>
                                        <option value="warranty" @selected(old('type') === 'warranty')>Warranty claim</option>
                                        <option value="wrong_item" @selected(old('type') === 'wrong_item')>Wrong / damaged item</option>
                                    </select>

                                    <label>Reason*</label>
                                    <select name="reason" id="claimReason" required data-old="{{ old('reason') }}">
                                        <option value="">Choose a reason</option>
                                    </select>

                                    <label>Describe the problem*</label>
                                    <textarea name="details" rows="4" maxlength="1500" required>{{ old('details') }}</textarea>

                                    <label>Photos* (up to 5, JPG/PNG/WEBP, 1 MB each)</label>
                                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>

                                    @if ($errors->return->any())
                                        <div class="claim-note bad">{{ $errors->return->first() }}</div>
                                    @endif
                                    <button type="submit" class="claim-btn" style="background:var(--primary)">Submit request</button>
                                </form>
                            </details>

                            <script>
                                (function () {
                                    var reasons = @json(\App\Http\Controllers\CustomerClaimController::CLAIM_REASONS);
                                    var type = document.getElementById('claimType');
                                    var reason = document.getElementById('claimReason');
                                    function fill() {
                                        var old = reason.dataset.old || '';
                                        reason.innerHTML = '<option value="">Choose a reason</option>';
                                        (reasons[type.value] || []).forEach(function (r) {
                                            var o = document.createElement('option');
                                            o.value = r;
                                            o.textContent = r;
                                            if (r === old) o.selected = true;
                                            reason.appendChild(o);
                                        });
                                        reason.dataset.old = '';
                                    }
                                    type.addEventListener('change', fill);
                                    fill();
                                })();
                            </script>
                        @endif

                        <div class="od-sec">
                            <h3>Product Details</h3>
                            @foreach ($order->items as $item)
                                            @php
            $product = $products->get($item->product_id);
            $image = $product?->mainImage()?->url;
                                            @endphp
                                            <div class="p-box">
                                                <div class="thumb">
                                                    @if ($image) <img src="{{ $image }}" alt=""> @else {!! $placeholder !!} @endif
                                                </div>
                                                <div>
                                                    <h4 class="p-name notranslate" translate="no">{{ $item->product_name }}</h4>
                                                    @if ($item->variation_label)
                                                        <div class="p-sub">{{ $item->variation_label }}</div>
                                                    @endif
                                                        @php
            $brandMeta = array_filter([
                $product?->brand?->name ? 'Brand: ' . $product->brand->name : null,
                filled($product?->brand?->sold_by) ? 'Sold by: ' . trim($product->brand->sold_by) : null,
            ]);
                                                        @endphp
                                                        @if (count($brandMeta))
                                                            <div class="p-sub" style="color:#111827;font-weight:600">{{ implode('  |  ', $brandMeta) }}</div>
                                                        @endif
                                                        <div class="p-price">৳{{ number_format((float) $item->unit_price) }}</div>
                                                        <div class="p-sub">Qty: {{ $item->quantity }}</div>
                                                        @if ($item->installation_name)
                                                            <div class="p-sub">{{ $item->installation_name }}: ৳{{ number_format((float) $item->installation_charge) }}
                                                                each</div>
                                                        @endif
                                                        </div>
                                                        </div>
                            @endforeach
                                            </div>

                                            <div class="od-sec">
                                                <div class="sum-head">
                                                    <h3>Order Summary</h3>
                                                    <h3>Order Total</h3>
                                                </div>

                                                <div class="sum-row"><span>Subtotal({{ $order->items->sum('quantity') }})</span><span>৳
                                                        {{ number_format((float) $order->subtotal) }}</span></div>
                                                <div class="sum-row"><span>Shipping</span><span>৳ {{ number_format((float) $order->shipping_total) }}</span></div>
                                                @if ((float) $order->installation_total > 0)
                                                    <div class="sum-row"><span>Installation</span><span>৳ {{ number_format((float) $order->installation_total) }}</span>
                                                    </div>
                                                @endif
                                                @if ((float) $order->extra_charge > 0)
                                                    <div class="sum-row"><span>Extra charge</span><span>৳ {{ number_format((float) $order->extra_charge) }}</span></div>
                                                @endif
                                                @php
        $couponOff = (float) $order->coupon_discount;
        $offerOff = (float) $order->checkout_discount;
        $pointsOff = max(0, (float) $order->discount - $couponOff - $offerOff);
                                                @endphp
                                                @if ($couponOff > 0)
                                                    <div class="sum-row"><span>Coupon{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span><span>− ৳
                                                            {{ number_format($couponOff) }}</span></div>
                                                @endif
                                                @if ($offerOff > 0)
                                                    <div class="sum-row"><span>Checkout Discount</span><span>− ৳ {{ number_format($offerOff) }}</span></div>
                                                @endif
                                                @if ($pointsOff > 0)
                                                    <div class="sum-row"><span>Points Discount</span><span>− ৳ {{ number_format($pointsOff) }}</span></div>
                                                @endif

                                                <div class="sum-total"><span>Grand Total</span><span>৳ {{ number_format((float) $order->total) }}</span></div>

                                                @if ($status === 'delivered' && $rewardPoints > 0)
                                                    <div class="reward">🎁 You earned {{ number_format($rewardPoints) }} reward points on this order.</div>
                                                @elseif (!in_array($status, ['delivered', 'cancelled'], true) && $rewardPoints > 0)
                                                    <div class="reward">🎁 You will earn {{ number_format($rewardPoints) }} reward points once this order is delivered.
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="od-sec">
                                                <h3>Payment Information</h3>
                                                <div class="pay-title">
                                                    @if ($status === 'cancelled') Cancelled
                                                    @elseif ($due <= 0) Paid
                                                    @elseif ($paid > 0) Partially paid
                                                    @else Payment pending
                                                    @endif
                                                </div>

                                                @php
        $methodNames = ['cod' => 'Cash on Delivery', 'card_on_delivery' => 'Card on Delivery'];
                                                @endphp
                                                @if ($order->payment_method)
                                                    <div class="muted" style="margin-bottom:6px">Payment method:
                                                        <strong style="color:var(--text)">{{ $methodNames[$order->payment_method] ?? $order->payment_method }}</strong>
                                                    </div>
                                                @endif

                                                <div class="muted">
                                                    @foreach ($order->payments as $payment)
                                                        Paid ৳{{ number_format((float) $payment->amount) }} via {{ $payment->method?->getLabel() ?? 'Cash' }}<br>
                                                    @endforeach
                                                    @if ($status !== 'cancelled' && $due > 0)
                                                        ৳{{ number_format($due) }} to be paid on delivery
                                                    @endif
                                                </div>
                                                </div>

                                                <div class="od-sec" style="border-bottom:0">
                                                    <div class="two">
                                                        <div>
                                                            <h3>Delivery Information</h3>
                                                            <div class="pay-title">{{ $order->delivery_type_name ?: 'Standard delivery' }}</div>
                                                            @if ($order->delivery_instruction)
                                                                <div class="muted">Note: {{ $order->delivery_instruction }}</div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <h3>Shipping Address</h3>
                                                            <div class="muted">
                                                                <strong style="color:var(--text)">{{ $ship['name'] ?? '' }}</strong><br>
                                                                {{ $addressParts }}<br>
                                                                Phone: {{ $ship['phone'] ?? '' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
    @endsection