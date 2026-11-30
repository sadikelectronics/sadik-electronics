@extends('account.layout')
@section('title', 'My Orders — Sadik Electronics')

@push('styles')
    <style>
        .orders-title {
            margin: 0 0 18px;
            font-size: 22px;
            color: var(--primary);
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .group-label {
            display: inline-block;
            border-radius: 99px;
            padding: 9px 22px;
            font: 600 15px Inter, sans-serif;
            margin: 6px 0 16px;
        }

        .group-label.on {
            background: var(--primary);
            color: #fff;
        }

        .group-label.off {
            background: #E5E7EB;
            color: var(--text);
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .tabs a {
            border-radius: 99px;
            padding: 7px 20px;
            background: #F1F3F2;
            color: var(--text);
            font: 500 14px Inter, sans-serif;
        }

        .tabs a.active {
            background: var(--primary);
            color: #fff;
        }

        .order-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 16px;
            overflow: hidden;
        }

        .order-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-bottom: 1px solid var(--border);
        }

        .order-head small {
            display: block;
            color: var(--muted);
            font-size: 12.5px;
        }

        .order-no {
            color: var(--muted);
            font-size: 14px;
        }

        .order-no a {
            color: var(--primary);
            font-weight: 600;
        }

        .badge {
            border-radius: 99px;
            padding: 7px 18px;
            font: 600 13px Inter, sans-serif;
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

        .o-item {
            display: flex;
            gap: 18px;
            align-items: center;
            padding: 14px 18px;
        }

        .o-item+.o-item {
            border-top: 1px dashed var(--border);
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

        .o-info {
            flex: 1;
            min-width: 0;
        }

        .o-name {
            font: 600 17px 'Plus Jakarta Sans', sans-serif;
            margin: 0 0 4px;
        }

        .o-var {
            color: var(--muted);
            font-size: 13px;
        }

        .o-price {
            color: var(--primary);
            font: 700 20px 'Plus Jakarta Sans', sans-serif;
            margin: 4px 0;
        }

        .o-qty {
            color: var(--muted);
            font-size: 14px;
        }

        .o-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .o-btn {
            min-width: 140px;
            text-align: center;
            border-radius: 99px;
            padding: 9px 18px;
            font: 500 14px Inter, sans-serif;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            cursor: pointer;
        }

        .o-btn.dark {
            background: #4B5563;
            border-color: #4B5563;
            color: #fff;
        }

        .o-btn.write {
            border-color: var(--primary);
            color: var(--primary);
            font-weight: 600;
        }

        .o-btn.write:hover {
            background: var(--primary);
            color: #fff;
        }

        .o-btn[disabled] {
            opacity: .55;
            cursor: not-allowed;
        }

        .empty-note {
            color: var(--muted);
            padding: 20px 4px 30px;
        }

        /* Review popup */
        dialog.modal.review {
            width: min(560px, 94vw);
        }

        .rv-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 20px 24px 14px;
            border-bottom: 1px solid var(--border);
        }

        .rv-head h3 {
            margin: 0;
            font-size: 18px;
            color: var(--secondary);
            line-height: 1.35;
        }

        .rv-close {
            border: 0;
            background: #EEF2F1;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            color: var(--muted);
            flex-shrink: 0;
        }

        .rv-close:hover {
            background: #E1E8E6;
        }

        .rv-body {
            padding: 20px 24px 24px;
        }

        .rv-label {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
            display: block;
        }

        .rv-label i {
            color: #DC2626;
            font-style: normal;
        }

        .stars {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 18px;
        }

        .stars button {
            background: none;
            border: 0;
            padding: 2px;
            cursor: pointer;
            line-height: 0;
        }

        .stars svg {
            width: 34px;
            height: 34px;
            fill: #E5E7EB;
            stroke: #E5E7EB;
            stroke-width: 1;
            stroke-linejoin: round;
            transition: transform .1s;
        }

        .stars button:hover svg {
            transform: scale(1.12);
        }

        .stars button.on svg {
            fill: #F59E0B;
            stroke: #F59E0B;
        }

        .stars .rate-text {
            margin-left: 12px;
            font-weight: 600;
            font-size: 14px;
            color: var(--secondary);
        }

        .rv-field {
            margin-bottom: 16px;
        }

        .rv-field input[readonly] {
            background: #F3F4F6;
            color: var(--muted);
        }

        .rv-field textarea {
            width: 100%;
            min-height: 130px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font: 15px Inter, sans-serif;
            resize: vertical;
        }

        .rv-field textarea:focus {
            outline: 2px solid color-mix(in srgb, var(--primary) 35%, transparent);
            border-color: var(--primary);
        }

        .rv-previews {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .rv-previews .p {
            position: relative;
            width: 72px;
            height: 72px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .rv-previews img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .rv-previews button {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 20px;
            height: 20px;
            border: 0;
            border-radius: 50%;
            background: rgba(0, 0, 0, .65);
            color: #fff;
            cursor: pointer;
            font-size: 12px;
            line-height: 1;
        }

        .rv-actions {
            display: flex;
            gap: 12px;
        }

        .rv-actions .btn {
            width: auto;
            flex: 1;
        }

        .rv-add {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .rv-add svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .rv-errors {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #B91C1C;
            border-radius: var(--radius);
            padding: 10px 14px;
            margin-bottom: 14px;
            font-size: 13.5px;
        }

        .rv-errors ul {
            margin: 0;
            padding-left: 18px;
        }

        .rv-hint {
            color: var(--muted);
            font-size: 12.5px;
            margin: -8px 0 14px;
        }

        /* ---------- Mobile ---------- */
        @media (max-width: 760px) {
            .orders-title {
                font-size: 19px;
                margin: 0 0 12px;
                padding-bottom: 10px;
            }

            .group-label {
                padding: 7px 16px;
                font-size: 13.5px;
                margin: 2px 0 12px;
            }

            .tabs {
                gap: 8px;
                margin-bottom: 12px;
            }

            .tabs a {
                padding: 6px 16px;
                font-size: 13px;
            }

            .order-card {
                margin-bottom: 12px;
            }

            .order-head {
                padding: 10px 12px;
                align-items: flex-start;
            }

            .order-no {
                font-size: 13px;
            }

            .order-head small {
                font-size: 12px;
                margin-top: 2px;
            }

            .badge {
                padding: 5px 12px;
                font-size: 12px;
            }

            /* image + details on top, buttons on their own row below */
            .o-item {
                flex-wrap: wrap;
                gap: 8px 12px;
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

            .o-info {
                flex: 1 1 0;
                min-width: 0;
            }

            .o-name {
                font-size: 14px;
                line-height: 1.4;
                margin: 0 0 2px;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .o-var {
                font-size: 12px;
            }

            .o-price {
                font-size: 16px;
                margin: 2px 0;
            }

            .o-qty {
                font-size: 12.5px;
            }

            .o-actions {
                flex: 1 0 100%;
                flex-direction: row;
                gap: 8px;
            }

            .o-btn {
                flex: 1 1 0;
                min-width: 0;
                padding: 8px 10px;
                font-size: 13px;
            }

            .empty-note {
                padding: 12px 2px 20px;
                font-size: 14px;
            }

            /* review popup */
            .rv-head {
                padding: 14px 16px 10px;
            }

            .rv-head h3 {
                font-size: 16px;
            }

            .rv-body {
                padding: 14px 16px 18px;
            }

            .stars {
                margin-bottom: 14px;
            }

            .stars svg {
                width: 30px;
                height: 30px;
            }

            .stars .rate-text {
                margin-left: 8px;
                font-size: 13px;
            }

            .rv-field textarea {
                min-height: 100px;
                font-size: 14.5px;
            }

            .rv-actions {
                gap: 8px;
            }

            .rv-actions .btn {
                padding: 0 10px;
                font-size: 14px;
            }
        }
    </style>
@endpush

@php
    $placeholder = '<svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/></svg>';
@endphp

@section('account')
    <h2 class="orders-title">My Orders</h2>

    <span class="group-label on">Ongoing Order</span>

    @forelse ($ongoing as $order)
        @include('account.partials.order-card', ['order' => $order, 'products' => $products, 'placeholder' => $placeholder, 'reviewed' => $reviewed])
    @empty
        <div class="empty-note">You have no ongoing orders.</div>
    @endforelse

    <div style="height:14px"></div>
    <span class="group-label off">Past Orders</span>

    <div class="tabs">
        <a href="{{ route('account.orders') }}" class="{{ $tab === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('account.orders', ['tab' => 'cancelled']) }}"
            class="{{ $tab === 'cancelled' ? 'active' : '' }}">Cancelled</a>
    </div>

    @forelse ($past as $order)
        @include('account.partials.order-card', ['order' => $order, 'products' => $products, 'placeholder' => $placeholder, 'reviewed' => $reviewed])
    @empty
        <div class="empty-note">No past orders.</div>
    @endforelse

    {{-- Write review popup --}}
    <dialog class="modal review" id="review-modal">
        <div class="rv-head">
            <h3 id="rv-product">Write a review</h3>
            <button type="button" class="rv-close" aria-label="Close"
                onclick="document.getElementById('review-modal').close()">×</button>
        </div>

        <form method="POST" action="{{ route('account.reviews.store') }}" enctype="multipart/form-data" class="rv-body"
            id="review-form" novalidate>
            @csrf
            <input type="hidden" name="order_item_id" id="rv-item" value="">
            <input type="hidden" name="rating" id="rv-rating" value="5">

            @if ($errors->review->any())
                <div class="rv-errors">
                    <ul>@foreach ($errors->review->all() as $error)
                    <li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <span class="rv-label">Your rating <i>*</i></span>
            <div class="stars" id="rv-stars">
                @for ($i = 1; $i <= 5; $i++)
                    <button type="button" data-v="{{ $i }}" aria-label="{{ $i }} star">
                        <svg viewBox="0 0 24 24">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                    </button>
                @endfor
                <span class="rate-text" id="rv-rate-text">Very Good</span>
            </div>

            <div class="rv-field">
                <label for="rv-name">Your name</label>
                <input type="text" id="rv-name" value="{{ $customer->name }}" readonly>
            </div>

            <div class="rv-field">
                <label for="rv-comment">Your review <span style="color:#DC2626">*</span></label>
                <textarea id="rv-comment" name="comment"
                    placeholder="Please share your feedback">{{ old('comment') }}</textarea>
            </div>

            <div class="rv-previews" id="rv-previews"></div>
            <input type="file" id="rv-images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple hidden>
            <div class="rv-hint">Up to 5 photos, JPG / PNG / WEBP, 1 MB each.</div>

            <div class="rv-actions">
                <button type="button" class="btn ghost rv-add" id="rv-add">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <circle cx="9" cy="9" r="2" />
                        <path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21" />
                    </svg>
                    Add Images
                </button>
                <button type="submit" class="btn">Submit Review</button>
            </div>
            </form>
            </dialog>

            <script>
                const rvModal = document.getElementById('review-modal');
                const rvItem = document.getElementById('rv-item');
                const rvRating = document.getElementById('rv-rating');
                const rvText = document.getElementById('rv-rate-text');
                const rvStars = document.querySelectorAll('#rv-stars button');
                const rvInput = document.getElementById('rv-images');
                const rvPreviews = document.getElementById('rv-previews');
                const rvLabels = ['', 'Very Bad', 'Bad', 'Okay', 'Good', 'Very Good'];
                let rvFiles = [];

                    function setRating(v) {
                        v = parseInt(v) || 5;
                        rvRating.value = v;
                        rvText.textContent = rvLabels[v];
                        rvStars.forEach(b => b.classList.toggle('on', parseInt(b.dataset.v) <= v));
                    }

                    rvStars.forEach(b => b.addEventListener('click', () => setRating(b.dataset.v)));

                    function renderPreviews() {
                        const dt = new DataTransfer();
                        rvFiles.forEach(f => dt.items.add(f));
                        rvInput.files = dt.files;

                    rvPreviews.innerHTML = '';
                    rvFiles.forEach((f, i) => {
                        const wrap = document.createElement('div');
                        wrap.className = 'p';
                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(f);
                        const rm = document.createElement('button');
                        rm.type = 'button';
                        rm.textContent = '×';
                        rm.addEventListener('click', () => { rvFiles.splice(i, 1); renderPreviews(); });
                        wrap.append(img, rm);
                        rvPreviews.appendChild(wrap);
                    });
                }

                    document.getElementById('rv-add').addEventListener('click', () => rvInput.click());

                    rvInput.addEventListener('change', () => {
                        Array.from(rvInput.files).forEach(f => {
                            if (rvFiles.length >= 5) return;
                        if (f.size > 1 * 1024 * 1024) { alert(f.name + ' is larger than 1 MB.'); return; }
                        rvFiles.push(f);
                    });
                    renderPreviews();
                });

                    function openReview(d) {
                        d = d || {};
                        rvItem.value = d.item || '';
                        document.getElementById('rv-product').textContent = d.name || 'Write a review';
                        setRating(d.rating || 5);
                        document.getElementById('rv-comment').value = d.comment || '';
                        rvFiles = [];
                        renderPreviews();
                        rvModal.showModal();
                    }
                </script>

            @if ($errors->review->any())
                <script>
                    openReview({
                        item: @json(old('order_item_id')),
                        name: @json(old('product_name')),
                        rating: @json(old('rating', 5)),
                        comment: @json(old('comment')),
                    });
                </script>
            @endif
@endsection
