@php
    $logo = $site->footerLogoUrl();
    $columns = collect($site->footer_columns ?? [])->filter(fn($c) => !empty($c['title']))->values();
    $socials = $site->socials();
    $phones = $site->phones();
    $copyright = str_replace('{year}', date('Y'), $site->copyright ?: '© {year} ' . $site->site_name . '. All rights reserved.');

    $icons = [
        'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
        'youtube' => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
        'tiktok' => '<path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>',
        'twitter' => '<path d="M4 4l16 16M20 4L4 20"/>',
        'whatsapp' => '<path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/>',
    ];
@endphp

<style>
    .sx-footer {
        background: var(--primary, #0F766E);
        color: #fff;
        margin-top: 56px;
        font: 16px/1.6 Inter, sans-serif;
    }

    .sx-footer a {
        color: #fff;
        text-decoration: none;
    }

    .sx-footer a:hover {
        text-decoration: none;
        color: #2a2a2a;
        transition: 0.5s all ease-in-out;
    }

    .sx-foot-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 48px 64px;
        padding: 44px 24px 40px;
        max-width: 1440px;
        margin: 0 auto;
    }

    .sx-foot-info {
        flex: 1.6 1 340px;
        max-width: 520px;
        min-width: 0;
    }

    .sx-foot-menu {
        flex: 1 1 170px;
        min-width: 0;
    }

    .sx-foot-info img.logo {
        height: 56px;
        width: auto;
        display: block;
        margin-bottom: 26px;
    }

    .sx-foot-info b.logo {
        display: block;
        font: 800 28px 'Plus Jakarta Sans', sans-serif;
        margin-bottom: 26px;
    }

    .sx-line {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .sx-line svg {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        margin-top: 1px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .sx-line div {
        line-height: 1.55;
        word-break: break-word;
    }

    .sx-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    .sx-socials a {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #fff;
        display: grid;
        place-items: center;
        transition: transform .3s, background .3s;
    }

    .sx-socials a:hover {
        transform: translateY(-5px);
        background: #F1F5F4;
        text-decoration: none;
    }

    .sx-socials svg {
        width: 22px;
        height: 22px;
        stroke: var(--primary, #0F766E);
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .sx-foot-menu h4,
    .sx-foot-menu h3 {
        margin: 0 0 20px;
        font: 600 18px 'Plus Jakarta Sans', sans-serif;
        text-transform: uppercase;
        letter-spacing: .2px;
    }

    .sx-foot-menu ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sx-foot-menu li {
        margin-bottom: 8px;
        font-size: 16px;
    }

    .sx-foot-bottom {
        border-top: 1px solid rgba(255, 255, 255, .22);
    }

    .sx-foot-bottom .in {
        max-width: 1440px;
        margin: 0 auto;
        padding: 16px 24px;
        font-size: 14px;
        color: rgba(255, 255, 255, .95);
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* ---------- Tablet ---------- */
    @media (max-width: 1000px) {
        .sx-foot-grid {
            gap: 36px 40px;
        }

        .sx-foot-info {
            flex-basis: 100%;
            max-width: none;
        }
    }

    /* ---------- Mobile ---------- */
    @media (max-width: 760px) {
        .sx-footer {
            margin-top: 36px;
            font-size: 14px;
        }

        /* info on top, link columns two per row */
        .sx-foot-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px 16px;
            padding: 26px 16px 22px;
        }

        .sx-foot-info {
            grid-column: 1 / -1;
            max-width: none;
        }

        .sx-foot-info img.logo {
            height: 40px;
            margin-bottom: 16px;
        }

        .sx-foot-info b.logo {
            font-size: 22px;
            margin-bottom: 16px;
        }

        .sx-foot-info p {
            font-size: 13.5px;
            margin-bottom: 16px !important;
        }

        .sx-line {
            gap: 10px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .sx-line svg {
            width: 20px;
            height: 20px;
        }

        .sx-socials {
            gap: 10px;
            margin-top: 14px;
        }

        .sx-socials a {
            width: 38px;
            height: 38px;
        }

        .sx-socials svg {
            width: 18px;
            height: 18px;
        }

        .sx-foot-menu {
            flex-basis: auto;
        }

        .sx-foot-menu h4,
        .sx-foot-menu h3 {
            margin: 0 0 10px;
            font-size: 14.5px;
        }

        .sx-foot-menu li {
            margin-bottom: 6px;
            font-size: 14px;
            line-height: 1.45;
        }

        .sx-foot-bottom .in {
            padding: 12px 16px;
            padding-right: 72px;
            /* keeps the text clear of the chat button */
            font-size: 12.5px;
        }
    }
</style>

<footer class="sx-footer">
    <div class="sx-foot-grid">
        <div class="sx-foot-info">
            @if ($logo)
                <img class="logo" src="{{ $logo }}" alt="{{ $site->site_name }}">
            @else
                <b class="logo">{{ $site->site_name }}</b>
            @endif

            @if ($site->footer_about)
                <p style="margin:0 0 24px;opacity:.9">{{ $site->footer_about }}</p>
            @endif

            @if ($site->address)
                <div class="sx-line">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    <div>{!! nl2br(e($site->address)) !!}</div>
                </div>
            @endif

            @if ($phones)
                <div class="sx-line">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <div>
                        @foreach ($phones as $phone)
                            <a
                                href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">{{ $phone }}</a>@if (!$loop->last)<br>@endif
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($site->email)
                <div class="sx-line">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                    <div><a href="mailto:{{ $site->email }}">{{ $site->email }}</a></div>
                </div>
            @endif

            @if ($site->working_hours)
                <div class="sx-line">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    <div>{{ $site->working_hours }}</div>
                </div>
            @endif

            @if ($socials)
                <div class="sx-socials">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"
                            title="{{ $social['label'] }}">
                            <svg viewBox="0 0 24 24">{!! $icons[$social['network']] ?? '' !!}</svg>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @foreach ($columns as $column)
            <div class="sx-foot-menu">
                <h3>{{ $column['title'] }}</h3>
                <ul>
                    @foreach ($column['links'] ?? [] as $link)
                        @if (!empty($link['label']) && !empty($link['url']))
                            <li><a href="{{ url($link['url']) }}">{{ $link['label'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <div class="sx-foot-bottom">
        <div class="in">
            <span>{{ $copyright }}</span>
        </div>
    </div>
</footer>