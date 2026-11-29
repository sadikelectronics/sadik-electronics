@php
    $marquee = trim((string) $seo->marquee_text);
    $hasContent = filled(trim(strip_tags((string) $seo->content)));
@endphp

@if ($marquee !== '' || $hasContent)
    <style>
        .hc-marq {
            margin-top: 36px;
            overflow: hidden;
            white-space: nowrap;
            -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        }

        .hc-marq-track {
            display: inline-flex;
            animation: hc-marq 120s linear infinite;
        }

        .hc-marq:hover .hc-marq-track {
            animation-play-state: paused;
        }

        .hc-marq-track span {
            padding-right: 60px;
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
        }

        @keyframes hc-marq {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hc-marq-track {
                animation: none;
            }
        }

        .hc-seo {
            margin-top: 28px;
            color: var(--text);
            font-size: 16px;
            line-height: 1.7;
            text-align: justify;
        }

        .hc-seo h1,
        .hc-seo h2,
        .hc-seo h3,
        .hc-seo h4 {
            color: var(--primary);
            font-weight: 700;
            line-height: 1.25;
            text-align: left;
            margin: 1.1em 0 .5em;
        }

        .hc-seo h1 {
            font-size: 40px;
            margin-top: 0;
        }

        .hc-seo h2 {
            font-size: 30px;
        }

        .hc-seo h3 {
            font-size: 23px;
        }

        .hc-seo h4 {
            font-size: 19px;
        }

        .hc-seo p {
            margin: 0 0 .9em;
        }

        .hc-seo ul,
        .hc-seo ol {
            margin: 0 0 1em;
            padding-left: 1.4em;
            text-align: left;
        }

        .hc-seo ul {
            list-style: disc;
        }

        .hc-seo ol {
            list-style: decimal;
        }

        .hc-seo li {
            margin-bottom: .45em;
        }

        .hc-seo a {
            color: var(--primary);
            text-decoration: underline;
        }

        .hc-seo a:hover {
            color: var(--secondary);
        }

        .hc-seo img {
            max-width: 100%;
            height: auto;
        }

        .hc-seo blockquote {
            margin: 0 0 1em;
            padding: 4px 16px;
            border-left: 3px solid var(--border);
            color: var(--muted);
        }

        @media (max-width: 900px) {
            .hc-marq {
                margin-top: 24px;
            }

            .hc-marq-track span {
                font-size: 17px;
                padding-right: 36px;
            }

            .hc-seo {
                font-size: 15px;
                text-align: left;
            }

            .hc-seo h1 {
                font-size: 26px;
            }

            .hc-seo h2 {
                font-size: 21px;
            }

            .hc-seo h3 {
                font-size: 18px;
            }
        }
    </style>

    @if ($marquee !== '')
        <div class="hc-marq" aria-label="{{ $marquee }}">
            <div class="hc-marq-track">
                <span>{{ $marquee }}</span><span>{{ $marquee }}</span>
                <span>{{ $marquee }}</span><span>{{ $marquee }}</span>
            </div>
        </div>
    @endif

    @if ($hasContent)
        <section class="hc-seo">{!! $seo->content !!}</section>
    @endif
@endif