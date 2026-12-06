@php
$items = collect($s->product_ids ?? [])->map(fn($id) => $products->get($id))->filter()->values();
$all = filled($s->url) ? (preg_match('#^https?://#i', $s->url) ? $s->url : url($s->url)) : null;
@endphp

@if ($items->isNotEmpty())
    @once
        <style>
            .hc-sec {
                margin-top: 28px;
                content-visibility: auto;
                contain-intrinsic-size: auto 500px;
                overflow-clip-margin: 24px;
            }

            .hc-head {
                display: flex;
                align-items: baseline;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 14px;
            }

            .hc-title {
                margin: 0;
                font-size: 24px;
                font-weight: 800;
                line-height: 1.2;
                color: var(--text);
            }

            .hc-all {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 18px;
                border-radius: 6px;
                background: var(--primary);
                color: #fff;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
                white-space: nowrap;
                transition: background .2s, transform .2s, box-shadow .2s;
            }

            .hc-all:hover {
                background: var(--secondary);
                color: #fff;
                transform: translateY(-1px);
                box-shadow: 0 6px 14px rgba(15, 118, 110, .28);
            }

            .hc-all span {
                display: inline-block;
                transition: transform .2s;
            }

            .hc-all:hover span {
                transform: translateX(3px);
            }

            .hc-grid {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 14px;
            }

            @media (max-width: 1100px) {
                .hc-grid {
                    grid-template-columns: repeat(4, minmax(0, 1fr));
                }
            }

            @media (max-width: 900px) {
                .hc-sec {
                    margin-top: 22px;
                }

                .hc-title {
                    font-size: 20px;
                }

                .hc-grid {
                    display: flex;
                    gap: 10px;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    scrollbar-width: none;
                    -webkit-overflow-scrolling: touch;
                }

                .hc-grid::-webkit-scrollbar {
                    display: none;
                }

                /* 2 full cards + a small part of the third */
                .hc-item {
                    flex: 0 0 calc((100% - 20px) / 2.25);
                    scroll-snap-align: start;
                    min-width: 0;
                    display: flex;
                }

                .hc-item>* {
                    width: 100%;
                }

                /* compact card for the narrow slider */
                .hc-item .pc {
                    padding: 8px;
                    border-radius: 10px;
                }

                .hc-item .pc-top {
                    min-height: 26px;
                }

                .hc-item .pc-badge {
                    padding: 3px 8px;
                    font-size: 11px;
                }

                .hc-item .pc-icons {
                    gap: 4px;
                }

                .hc-item .pc-ic {
                    width: 26px;
                    height: 26px;
                }

                .hc-item .pc-ic svg {
                    width: 13px;
                    height: 13px;
                }

                .hc-item .pc-img {
                    margin: 4px 0 8px;
                }

                .hc-item .pc-name {
                    font-size: 12.5px;
                    line-height: 1.45;
                    min-height: 36px;
                }

                .hc-item .pc-price {
                    gap: 6px;
                    margin-top: 4px;
                }

                .hc-item .pc-price b {
                    font-size: 15px;
                }

                .hc-item .pc-price s {
                    font-size: 11px;
                }

                .hc-item .pc-rate {
                    font-size: 11px;
                    gap: 4px;
                    margin-top: 4px;
                    flex-wrap: wrap;
                }

                .hc-item .stars {
                    font-size: 12px;
                    letter-spacing: 1px;
                }

                .hc-item .pc-out {
                    font-size: 10px;
                    padding: 1px 6px;
                }

                .hc-all {
                    padding: 6px 12px;
                    font-size: 13px;
                }
            }
        </style>
    @endonce

        <section class="hc-sec">
            <div class="hc-head">
                <h2 class="hc-title">{{ $s->name }}</h2>
                @if ($all)
                    <a class="hc-all" href="{{ $all }}">View all <span>→</span></a>
                @endif
            </div>

            <div class="hc-grid">
                @foreach ($items as $p)
                    <div class="hc-item">
                        @include('partials.product-card', ['p' => $p, 'media' => $media, 'wishedIds' => $wishedIds])
                    </div>
                @endforeach
            </div>
        </section>
@endif