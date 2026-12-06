@php
$items = collect($s->category_ids ?? [])->map(fn($id) => $categories->get($id))->filter()->values();
@endphp

@if ($items->isNotEmpty())
    @once
        <style>
            .hc-cats {
                display: grid;
                grid-template-columns: repeat(8, minmax(0, 1fr));
                gap: 10px;
            }

            .hc-cat {
                display: flex;
                flex-direction: column;
                align-items: center;
                min-height: 175px;
                padding: 12px 8px 12px;
                background: #ffffff;
                border: 1px solid rgba(15, 118, 110, .4);
                border-radius: 6px;
                text-decoration: none;
                color: var(--text);
                text-align: center;
                transition: box-shadow .2s, transform .35s ease-in-out;
            }

            .hc-cat:hover {
                box-shadow: 0 6px 18px rgba(15, 118, 110, .14);
                transform: translateY(-2px);
            }

            .hc-cat-img {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                padding-bottom: 8px;
            }

            .hc-cat-img img {
                max-width: 100%;
                max-height: 105px;
                object-fit: contain;
            }

            .hc-cat-name {
                font-size: 16px;
                line-height: 1.35;
                margin-top: auto;
            }

            .hc-desc {
                margin: -8px 0 14px;
                font-size: 14px;
                color: var(--muted);
            }

            @media (max-width: 1100px) {
                .hc-cats {
                    grid-template-columns: repeat(6, minmax(0, 1fr));
                }
            }

            @media (max-width: 900px) {
                .hc-cats {
                    display: flex;
                    gap: 8px;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    scrollbar-width: none;
                    -webkit-overflow-scrolling: touch;
                }

                .hc-cats::-webkit-scrollbar {
                    display: none;
                }

                /* 3 and a half tiles */
                .hc-cat {
                    flex: 0 0 calc((100% - 30px) / 3.5);
                    scroll-snap-align: start;
                    min-height: 100px;
                    padding: 8px 4px 8px;
                }

                .hc-cat-img img {
                    max-height: 70px;
                }

                .hc-cat-name {
                    font-size: 14px;
                }
            }
        </style>
    @endonce

    <section class="hc-sec">
        <div class="hc-head">
            <h2 class="hc-title">{{ $s->name }}</h2>
        </div>
        @if (filled($s->description))
            <p class="hc-desc">{{ $s->description }}</p>
        @endif

        <div class="hc-cats">
            @foreach ($items as $c)
                @php $logo = ($m = $media->get($c->logo_id)) ? \App\Support\Thumb::url($m, 240) : null; @endphp
                <a class="hc-cat" href="{{ route('category.show', $c->slug) }}">
                    <span class="hc-cat-img">
                        @if ($logo)
                            <img src="{{ $logo }}" alt="{{ $c->name }}" loading="lazy">
                        @endif
                    </span>
                    <span class="hc-cat-name">{{ $c->name }}</span>
                </a>
            @endforeach
                </div>
                </section>
@endif