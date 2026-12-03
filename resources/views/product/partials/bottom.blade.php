@php
$hasSide = view()->exists('product.partials.sidebar') && !empty($bundle);

// Description comes from the rich editor; drop any script/style tags.
$descHtml = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', (string) $product->description);
$hasDesc = trim(strip_tags($descHtml, '<img><iframe><table><video>')) !== '';

// Specification: keep only rows that have a value, drop groups left empty.
$specGroups = collect($product->specifications ?? [])
    ->map(function ($g) {
        $rows = collect(array_values((array) ($g['rows'] ?? [])))
            ->concat(array_values((array) ($g['extras'] ?? [])))
            ->filter(fn($r) => trim((string) ($r['value'] ?? '')) !== '')
            ->values();

        return ['name' => $g['group'] ?? '', 'rows' => $rows];
    })
    ->filter(fn($g) => $g['rows']->isNotEmpty())
    ->values();
$hasSpec = $specGroups->isNotEmpty();

$tabCount = ($hasSpec ? 1 : 0) + ($hasDesc ? 1 : 0) + 2;
$star = '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>';
@endphp

<style>
    .pb-wrap {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 24px;
        margin-top: 20px;
        align-items: start;
    }

    .pb-wrap.with-side {
        grid-template-columns: minmax(0, 1fr) 340px;
    }

    @media (max-width: 1100px) {
        .pb-wrap.with-side {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .pb-tabs {
        position: sticky;
        top: var(--pd-hdr, 0px);
        z-index: 40;
        display: grid;
        gap: 10px;
        background: var(--bg);
        padding: 10px 0;
        margin-bottom: 10px;
    }

    .pb-tabs button {
        border: 1px solid var(--border);
        background: #fff;
        border-radius: 8px;
        padding: 13px 10px;
        font: 600 15px Inter, sans-serif;
        cursor: pointer;
        color: var(--text);
        transition: .15s;
    }

    .pb-tabs button:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .pb-tabs button.on {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .pb-sec {
        scroll-margin-top: calc(var(--pd-hdr, 0px) + var(--pd-tabs, 60px) + 10px);
    }

    .pb-card {
        background: #fff;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .pb-card>h2 {
        margin: 0 0 16px;
        font: 700 24px 'Plus Jakarta Sans', sans-serif;
        color: var(--secondary);
    }

    /* Description */
    .pb-prose {
        font: 400 15.5px/1.8 Inter, sans-serif;
        color: var(--text);
        overflow-wrap: anywhere;
    }

    /* description text: regular weight, even if the content was pasted as bold */
    .pb-prose :where(p, li, span, div, strong, b, em, td, a) {
        font-weight: 500 !important;
    }

    .pb-prose h1,
    .pb-prose h2,
    .pb-prose h3,
    .pb-prose h4 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--primary);
        line-height: 1.3;
        margin: 26px 0 10px;
    }

    .pb-prose h1 {
        font-size: 26px;
    }

    .pb-prose h2 {
        font-size: 22px;
    }

    .pb-prose h3 {
        font-size: 18px;
    }

    .pb-prose h4 {
        font-size: 16px;
    }

    .pb-prose> :first-child {
        margin-top: 0;
    }

    .pb-prose p {
        margin: 0 0 14px;
    }

    .pb-prose ul,
    .pb-prose ol {
        margin: 0 0 14px;
        padding-left: 24px;
    }

    .pb-prose li {
        margin-bottom: 6px;
    }

    .pb-prose a {
        color: var(--primary);
        text-decoration: underline;
    }

    .pb-prose img,
    .pb-prose video,
    .pb-prose iframe {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }

    .pb-prose table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 0 16px;
        font-size: 14.5px;
        display: block;
        overflow-x: auto;
    }

    .pb-prose th,
    .pb-prose td {
        border: 1px solid var(--border);
        padding: 9px 12px;
        text-align: left;
    }

    .pb-prose th {
        background: #F1F7F5;
    }

    /* Specification */
    .sp-group {
        background: #F1F7F5;
        color: var(--primary);
        font: 700 15.5px 'Plus Jakarta Sans', sans-serif;
        padding: 12px 16px;
    }

    .sp-row {
        display: grid;
        grid-template-columns: minmax(150px, 30%) minmax(0, 1fr);
        gap: 16px;
        padding: 13px 16px;
        border-bottom: 1px solid #EEF3F2;
        font: 500 14.5px/1.6 Inter, sans-serif;
        color: var(--text);
    }

    .sp-label {
        font-weight: 600;
    }

    .sp-value {
        overflow-wrap: anywhere;
    }

    /* Reviews */
    .pb-rhead {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .pb-rhead h2 {
        margin: 0;
        font: 700 26px 'Plus Jakarta Sans', sans-serif;
        color: var(--text);
    }

    .pb-rhead p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 14.5px;
    }

    .pb-wr {
        border: 1.5px solid var(--primary);
        background: #fff;
        color: var(--primary);
        border-radius: 99px;
        padding: 10px 26px;
        font: 600 15.5px Inter, sans-serif;
        cursor: pointer;
        display: inline-block;
    }

    .pb-wr:hover {
        background: var(--primary);
        color: #fff;
    }

    .pb-sum {
        display: grid;
        grid-template-columns: 190px minmax(0, 1fr);
        gap: 28px;
        align-items: center;
        padding: 22px 0;
        border-bottom: 1px solid var(--border);
    }

    .pb-avg b {
        font: 800 46px 'Plus Jakarta Sans', sans-serif;
        color: var(--text);
    }

    .pb-avg b small {
        font-size: 24px;
        color: var(--muted);
        font-weight: 700;
    }

    .pb-avg .pb-st {
        display: flex;
        gap: 3px;
        margin: 6px 0;
    }

    .pb-avg span.note {
        color: var(--muted);
        font-size: 14px;
    }

    .pb-st svg {
        width: 18px;
        height: 18px;
        fill: #D1D5DB;
        stroke: none;
    }

    .pb-st svg.on {
        fill: #F59E0B;
    }

    .pb-bars {
        display: grid;
        gap: 9px;
    }

    .pb-bar {
        display: grid;
        grid-template-columns: 104px minmax(0, 1fr) 36px;
        align-items: center;
        gap: 12px;
    }

    .pb-bar .pb-st svg {
        width: 14px;
        height: 14px;
    }

    .pb-bar .pb-st {
        display: flex;
        gap: 2px;
    }

    .pb-track {
        height: 10px;
        background: #E5E7EB;
        border-radius: 99px;
        overflow: hidden;
    }

    .pb-fill {
        height: 100%;
        background: #F59E0B;
        border-radius: 99px;
    }

    .pb-bar .n {
        text-align: right;
        color: var(--muted);
        font-size: 14px;
    }

    .pb-rlist {
        max-height: 560px;
        overflow-y: auto;
        padding-right: 6px;
        scrollbar-width: thin;
    }

    .pb-rev {
        display: grid;
        grid-template-columns: 56px minmax(0, 1fr);
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid var(--border);
    }

    .pb-rev:last-child {
        border-bottom: 0;
    }

    .pb-ava {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #E5E7EB;
        display: grid;
        place-items: center;
        color: #6B7280;
    }

    .pb-ava svg {
        width: 28px;
        height: 28px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .pb-rname {
        font: 600 17px Inter, sans-serif;
        margin: 0 0 4px;
    }

    .pb-rmeta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        margin-bottom: 8px;
        color: var(--muted);
        font-size: 14px;
    }

    .pb-rmeta .pb-st svg {
        width: 17px;
        height: 17px;
    }

    .pb-rmeta .votes {
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .pb-rmeta .votes span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .pb-rmeta .votes svg {
        width: 17px;
        height: 17px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .pb-rmeta .date {
        margin-left: auto;
    }

    .pb-rcomment {
        margin: 0;
        font-size: 15.5px;
        line-height: 1.7;
        word-break: break-word;
    }

    .pb-rphotos {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .pb-rphotos img {
        width: 64px;
        height: 64px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border);
        display: block;
    }

    .pb-empty {
        text-align: center;
        color: var(--muted);
        padding: 40px 10px 20px;
    }

    .pb-empty svg {
        width: 64px;
        height: 64px;
        stroke: var(--primary);
        fill: none;
        stroke-width: 1.5;
        stroke-linecap: round;
        stroke-linejoin: round;
        opacity: .55;
        margin-bottom: 10px;
    }

    @media (max-width: 640px) {
        .pb-sum {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .pb-bar {
            grid-template-columns: 90px minmax(0, 1fr) 30px;
        }

        .pb-card {
            padding: 16px;
        }

        .pb-rev {
            grid-template-columns: 44px minmax(0, 1fr);
            gap: 12px;
        }

        .pb-ava {
            width: 42px;
            height: 42px;
        }

        .pb-rmeta .date {
            margin-left: 0;
            width: 100%;
        }
    }

    /* ---------- Mobile: tabs, description, reviews ---------- */
    @media (max-width: 560px) {
        .pb-wrap {
            gap: 16px;
            margin-top: 14px;
        }
        .sp-group {
            padding: 10px 12px;
            font-size: 14.5px;
        }

        .sp-row {
            grid-template-columns: 1fr;
            gap: 3px;
            padding: 10px 12px;
            font-size: 13.5px;
        }

        .sp-label {
            color: var(--muted);
            font-size: 12.5px;
        }

        /* tabs */
        .pb-tabs {
            gap: 8px;
            padding: 8px 0;
            margin-bottom: 8px;
        }

        .pb-tabs button {
            padding: 10px 4px;
            font-size: 13.5px;
            border-radius: 8px;
        }

        /* cards and headings: one size and one color everywhere */
        .pb-card {
            padding: 16px 14px;
            border-radius: 12px;
            margin-bottom: 14px;
        }

        .pb-card>h2,
        .pb-rhead h2 {
            font-size: 19px;
            line-height: 1.3;
            color: var(--secondary);
        }

        .pb-card>h2 {
            margin-bottom: 12px;
        }

        /* description: smaller, left aligned, even if the text was pasted with its own styles */
        .pb-prose {
            font-size: 14.5px;
            line-height: 1.7;
        }

        .pb-prose :where(p, li, span, div, td, th, a) {
            font-size: inherit !important;
            line-height: inherit !important;
            text-align: left !important;
        }

        .pb-prose p {
            margin-bottom: 12px;
        }

        .pb-prose h1 {
            font-size: 20px;
        }

        .pb-prose h2 {
            font-size: 18px;
        }

        .pb-prose h3 {
            font-size: 16px;
        }

        .pb-prose h4 {
            font-size: 15px;
        }

        .pb-prose h1,
        .pb-prose h2,
        .pb-prose h3,
        .pb-prose h4 {
            margin: 20px 0 8px;
        }

        .pb-prose ul,
        .pb-prose ol {
            padding-left: 20px;
        }

        .pb-prose table {
            font-size: 13px;
        }

        .pb-prose th,
        .pb-prose td {
            padding: 7px 9px;
        }

        /* section header: title on top, button under it (Reviews and Questions) */
        .pb-rhead {
            gap: 10px;
            padding-bottom: 12px;
        }

        .pb-rhead>div {
            flex: 1 1 100%;
        }

        .pb-rhead p {
            font-size: 13px;
            line-height: 1.45;
        }

        .pb-wr {
            padding: 8px 20px;
            font-size: 14px;
        }

        /* rating summary */
        .pb-sum {
            padding: 16px 0;
            gap: 14px;
        }

        .pb-avg b {
            font-size: 36px;
        }

        .pb-avg b small {
            font-size: 18px;
        }

        .pb-avg .pb-st svg {
            width: 16px;
            height: 16px;
        }

        .pb-avg span.note,
        .pb-bar .n {
            font-size: 13px;
        }

        .pb-bars {
            gap: 7px;
        }

        /* review list */
        .pb-rlist {
            max-height: 460px;
        }

        .pb-rev {
            padding: 14px 0;
        }

        .pb-rname {
            font-size: 15px;
        }

        .pb-rmeta {
            gap: 8px 12px;
            margin-bottom: 6px;
            font-size: 12.5px;
        }

        .pb-rcomment {
            font-size: 14px;
            line-height: 1.6;
        }

        .pb-rphotos img {
            width: 54px;
            height: 54px;
        }

        /* empty state */
        .pb-empty {
            padding: 26px 8px 10px;
            font-size: 14px;
        }

        .pb-empty svg {
            width: 52px;
            height: 52px;
        }
    }
</style>

<div class="pb-wrap {{ $hasSide ? 'with-side' : '' }}">
    <div class="pb-col">

        {{-- Tabs --}}
        <div class="pb-tabs" id="pb-tabs" style="grid-template-columns: repeat({{ $tabCount }}, 1fr)">
            @if ($hasSpec)
                <button type="button" data-target="pb-specification" class="on">Specification</button>
            @endif
            @if ($hasDesc)
                <button type="button" data-target="pb-description" class="{{ $hasSpec ? '' : 'on' }}">Description</button>
            @endif
            <button type="button" data-target="reviews" class="{{ ($hasSpec || $hasDesc) ? '' : 'on' }}">Reviews</button>
            <button type="button" data-target="questions">Questions</button>
        </div>

        {{-- Specification --}}
        @if ($hasSpec)
            <section class="pb-card pb-sec" id="pb-specification">
                <h2>Specification</h2>
                @foreach ($specGroups as $group)
                    <div style="margin-bottom: 14px; border: 1px solid #EEF3F2; border-radius: 8px; overflow: hidden">
                        @if (filled($group['name']))
                            <div class="sp-group">{{ $group['name'] }}</div>
                        @endif
                        @foreach ($group['rows'] as $row)
                            <div class="sp-row">
                                <div class="sp-label">{{ $row['label'] ?? '' }}</div>
                                <div class="sp-value">{!! nl2br(e(trim($row['value']))) !!}</div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </section>
        @endif

        {{-- Description --}}
        @if ($hasDesc)
            <section class="pb-card pb-sec" id="pb-description">
                <h2>Description</h2>
                <div class="pb-prose">{!! $descHtml !!}</div>
            </section>
        @endif

        {{-- Reviews --}}
        <section class="pb-card pb-sec" id="reviews">
            <div class="pb-rhead">
                <div>
                    <h2>Reviews ({{ $reviewCount }})</h2>
                    <p>Ratings &amp; Reviews of <span class="notranslate" translate="no">{{ $product->name }}</span></p>
                    </div>
                    
                    @if ($reviewState === 'ok')
                        <button type="button" class="pb-wr" onclick="pbOpenReview()">Write a Review</button>
                    @elseif ($reviewState === 'guest')
                        <button type="button" class="pb-wr" id="rv-login">Write a Review</button>
                    @else
                        <button type="button" class="pb-wr"
                            onclick="pdToast('{{ $reviewState === 'done' ? 'You have already reviewed this product' : 'You can review this product after your order is delivered' }}')">Write
                            a Review</button>
                    @endif
                    </div>
                    
                    @if ($reviewCount > 0)
                        <div class="pb-sum">
                            <div class="pb-avg">
                                <b>{{ number_format($avgRating, 1) }}<small>/5</small></b>
                                <div class="pb-st">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="{{ $i <= round($avgRating) ? 'on' : '' }}" viewBox="0 0 24 24">{!! $star !!}</svg>
                                    @endfor
                                </div>
                                <span class="note">{{ $positive }}% positive</span>
                            </div>

                            <div class="pb-bars">
                                @foreach ($ratingCounts as $stars => $count)
                                    <div class="pb-bar">
                                        <div class="pb-st">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="{{ $i <= $stars ? 'on' : '' }}" viewBox="0 0 24 24">{!! $star !!}</svg>
                                            @endfor
                                        </div>
                                        <div class="pb-track">
                                            <div class="pb-fill" style="width: {{ $reviewCount ? round($count / $reviewCount * 100) : 0 }}%"></div>
                                        </div>
                                        <span class="n">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pb-rlist">
                            @foreach ($reviews as $review)
                                @php
                                    $photos = collect($review->images ?? [])->map(fn($id) => $reviewMedia->get($id))->filter();
                                @endphp
                                <article class="pb-rev">
                                    <div class="pb-ava">
                                        <svg viewBox="0 0 24 24">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M4 21a8 8 0 0 1 16 0" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="pb-rname">{{ $review->customer_name }}</h3>
                                        <div class="pb-rmeta">
                                            <span class="pb-st" style="display:flex;gap:2px">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <svg class="{{ $i <= $review->rating ? 'on' : '' }}" viewBox="0 0 24 24">{!! $star !!}</svg>
                                                @endfor
                                            </span>
                                            <span class="votes">
                                                <span>
                                                    <svg viewBox="0 0 24 24">
                                                        <path
                                                            d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3" />
                                                    </svg>
                                                    {{ (int) $review->likes }}
                                                </span>
                                                <span>
                                                    <svg viewBox="0 0 24 24">
                                                        <path
                                                            d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17" />
                                                    </svg>
                                                    {{ (int) $review->dislikes }}
                                                </span>
                                            </span>
                                            <span class="date">{{ $review->created_at->format('F j, Y') }}</span>
                                        </div>
                                        <p class="pb-rcomment">{!! nl2br(e($review->comment)) !!}</p>

                                        @if ($photos->isNotEmpty())
                                            <div class="pb-rphotos">
                                                @foreach ($photos as $photo)
                                                    <a href="{{ $photo->url }}" target="_blank" rel="noopener"><img src="{{ $photo->url }}" alt=""
                                                            loading="lazy"></a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="pb-empty">
                            <svg viewBox="0 0 24 24">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                <path d="m9 10 2 2 4-4" />
                            </svg>
                            <div>This product has no reviews yet. Be the first to write a review.</div>
                        </div>
                    @endif
                    </section>
                    
                    {{-- Questions --}}
                    @include('product.partials.questions')
                    </div>
                    
                    @if ($hasSide)
                        @include('product.partials.sidebar')
                    @endif
                    </div>
                    
                    @if ($reviewState === 'ok')
                        @include('product.partials.review-modal')
                    @endif
                    
                    @if ($reviewState === 'guest')
                        <script>
                            // Guests: remember this page, then go to login. After login they come back to the Reviews section.
                            document.getElementById('rv-login').addEventListener('click', function () {
                                fetch('{{ route('product-question.store') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ product_id: {{ $product->id }}, anchor: 'reviews' })
                                })
                                    .then(function (r) { return r.json(); })
                                    .then(function (j) { window.location.href = (j && j.login) ? j.login : '{{ route('login') }}'; })
                                    .catch(function () { window.location.href = '{{ route('login') }}'; });
                            });
                        </script>
                    @endif
                    
                    <script>
                        (function () {
                            var header = document.querySelector('.sx-header');
                            var bar = document.getElementById('pb-tabs');
                            var tabs = bar ? bar.querySelectorAll('button') : [];

                            // Keep the sticky tab bar right under the sticky site header.
                            function setVars() {
                                var root = document.documentElement.style;
                                root.setProperty('--pd-hdr', (header ? header.offsetHeight : 0) + 'px');
                                root.setProperty('--pd-tabs', (bar ? bar.offsetHeight : 60) + 'px');
                            }
                            setVars();
                            window.addEventListener('resize', setVars);
                            window.addEventListener('load', setVars);

                            tabs.forEach(function (b) {
                                b.addEventListener('click', function () {
                                    var el = document.getElementById(b.dataset.target);
                                    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                });
                            });

                            // Highlight the tab of the section currently on screen.
                            function spy() {
                                if (!tabs.length) return;
                                var offset = (header ? header.offsetHeight : 0) + (bar ? bar.offsetHeight : 60) + 40;
                                var current = tabs[0];
                                tabs.forEach(function (b) {
                                    var el = document.getElementById(b.dataset.target);
                                    if (el && el.getBoundingClientRect().top - offset <= 0) current = b;
                                });
                                tabs.forEach(function (b) { b.classList.toggle('on', b === current); });
                            }
                            window.addEventListener('scroll', spy, { passive: true });
                            spy();

                            @if (session('status'))
                                window.addEventListener('load', function () { window.pdToast(@json(session('status'))); });
                            @endif
                        })();
                    </script>