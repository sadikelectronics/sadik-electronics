@if ($related->isNotEmpty() || $recent->isNotEmpty())
    @include('partials.listing-styles')

    <style>
        .mp {
            margin: 32px 0 8px;
        }

        .mp h2 {
            margin: 0 0 14px;
            font-size: 20px;
            color: var(--secondary);
        }

        .mp-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        @media (max-width: 1100px) {
            .mp-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .mp-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .mp-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
        }
    </style>

    @foreach ([['title' => 'Related products', 'items' => $related], ['title' => 'Recently viewed', 'items' => $recent]] as $block)
        @if ($block['items']->isNotEmpty())
            <section class="mp">
                <h2>{{ $block['title'] }}</h2>
                <div class="mp-grid">
                    @foreach ($block['items'] as $p)
                        @include('partials.product-card', ['p' => $p, 'media' => $cardMedia, 'wishedIds' => $wishedIds ?? []])
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    @include('partials.listing-scripts')
@endif