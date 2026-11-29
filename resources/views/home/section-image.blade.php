@php
    $imgs = collect($s->images ?? [])->map(fn($i) => [
        'src' => $media->get($i['image_id'] ?? 0)?->url,
        'href' => filled($i['url'] ?? null) ? (preg_match('#^https?://#i', $i['url']) ? $i['url'] : url($i['url'])) : null,
    ])->filter(fn($i) => $i['src'])->values();
@endphp

@if ($imgs->isNotEmpty())
    @once
        <style>
            .hc-imgs {
                display: grid;
                gap: 18px;
                margin-top: 24px;
            }

            .hc-imgs.n1 {
                grid-template-columns: 1fr;
                max-width: 1200px;
                margin-left: auto;
                margin-right: auto;
            }

            .hc-imgs.n2 {
                grid-template-columns: 1fr 1fr;
            }

            .hc-imgs a,
            .hc-imgs .hc-i {
                display: block;
                border-radius: 10px;
                overflow: hidden;
            }

            .hc-imgs img {
                display: block;
                width: 100%;
                height: auto;
            }

            @media (max-width: 900px) {
                .hc-imgs {
                    gap: 10px;
                    margin-top: 16px;
                }

                .hc-imgs.n2 {
                    grid-template-columns: 1fr;
                }

                .hc-imgs a,
                .hc-imgs .hc-i {
                    border-radius: 6px;
                }

                .hc-imgs.n1 {
                    max-width: none;
                }
            }
        </style>
    @endonce

    <section class="hc-imgs {{ $imgs->count() > 1 ? 'n2' : 'n1' }}">
        @foreach ($imgs as $i)
            @if ($i['href'])
                <a href="{{ $i['href'] }}"><img src="{{ $i['src'] }}" alt="" loading="lazy"></a>
            @else
                <div class="hc-i"><img src="{{ $i['src'] }}" alt="" loading="lazy"></div>
            @endif
        @endforeach
    </section>
@endif