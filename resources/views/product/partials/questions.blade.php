@php
$qaLoggedIn = \Illuminate\Support\Facades\Auth::guard('customer')->check();
$qaBase = \App\Models\Question::where('product_id', $product->id)->where('is_published', true);
$qaCount = (clone $qaBase)->count();
$qaList = (clone $qaBase)->latest()->limit(30)->get();
@endphp

<style>
    .qa-list {
        max-height: 560px;
        overflow-y: auto;
        padding-right: 6px;
        scrollbar-width: thin;
    }

    .qa-item {
        padding: 18px 0;
        border-bottom: 1px solid var(--border);
    }

    .qa-item:last-child {
        border-bottom: 0;
    }

    .qa-q {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .qa-tag {
        flex: none;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font: 700 13px 'Plus Jakarta Sans', sans-serif;
        background: #DDF3EE;
        color: var(--primary);
    }

    .qa-tag.a {
        background: var(--primary);
        color: #fff;
    }

    .qa-text {
        margin: 3px 0 0;
        font: 500 15.5px/1.6 Inter, sans-serif;
        color: var(--text);
        word-break: break-word;
    }

    .qa-by {
        margin-top: 4px;
        font: 400 13px Inter, sans-serif;
        color: var(--muted);
    }

    .qa-ans {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin: 12px 0 0 0;
        padding: 12px 14px;
        background: #F4F9F8;
        border-radius: 8px;
    }

    .qa-ans .qa-text {
        font-weight: 400;
    }

    .qa-modal {
        position: fixed;
        inset: 0;
        z-index: 450;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .qa-modal[hidden] {
        display: none;
    }

    .qa-back {
        position: absolute;
        inset: 0;
        background: rgba(17, 24, 39, .55);
    }

    .qa-sheet {
        position: relative;
        width: min(560px, 100%);
        max-height: 92vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .3);
    }

    .qa-x {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 50%;
        background: #EEF2F1;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        color: #374151;
    }

    .qa-x:hover {
        background: var(--primary);
        color: #fff;
    }

    .qa-prod {
        display: flex;
        gap: 14px;
        align-items: center;
        padding: 0 40px 16px 0;
        border-bottom: 1px solid var(--border);
    }

    .qa-prod img {
        width: 64px;
        height: 64px;
        object-fit: contain;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 4px;
        background: #fff;
        flex: none;
    }

    .qa-prod b {
        display: block;
        font: 700 16px/1.35 'Plus Jakarta Sans', sans-serif;
        color: var(--text);
    }

    .qa-prod span {
        font: 400 14px Inter, sans-serif;
        color: var(--muted);
    }

    .qa-sheet h3 {
        margin: 16px 0 12px;
        font: 700 20px 'Plus Jakarta Sans', sans-serif;
        color: var(--secondary);
    }

    .qa-sheet label {
        display: block;
        margin-bottom: 6px;
        font: 600 14.5px Inter, sans-serif;
    }

    .qa-sheet label i {
        color: #DC2626;
        font-style: normal;
    }

    .qa-sheet textarea {
        width: 100%;
        min-height: 130px;
        resize: vertical;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 12px;
        font: 400 15px/1.5 Inter, sans-serif;
        background: #F7FAF9;
        outline: none;
    }

    .qa-sheet textarea:focus {
        border-color: var(--primary);
        background: #fff;
    }

    .qa-err {
        min-height: 18px;
        margin-top: 6px;
        font: 500 13px Inter, sans-serif;
        color: #B91C1C;
    }

    .qa-submit {
        width: 100%;
        height: 50px;
        margin-top: 8px;
        border: 0;
        border-radius: 6px;
        background: var(--primary);
        color: #fff;
        font: 600 17px 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
    }

    .qa-submit:hover {
        background: var(--secondary);
    }

    .qa-submit[disabled] {
        background: #9CA3AF;
        cursor: wait;
    }

    @media (max-width: 560px) {
        .qa-list {
            max-height: 460px;
        }

        .qa-item {
            padding: 14px 0;
        }

        .qa-q {
            gap: 10px;
        }

        .qa-tag {
            width: 24px;
            height: 24px;
            font-size: 12px;
        }

        .qa-text {
            font-size: 14px;
            line-height: 1.55;
        }

        .qa-by {
            font-size: 12px;
        }

        .qa-ans {
            gap: 10px;
            padding: 10px 12px;
            margin-top: 10px;
        }

        .qa-modal {
            padding: 14px;
        }

        .qa-sheet {
            padding: 16px;
        }

        .qa-prod img {
            width: 52px;
            height: 52px;
        }

        .qa-prod b {
            font-size: 14.5px;
        }

        .qa-sheet h3 {
            font-size: 18px;
        }

        .qa-sheet textarea {
            min-height: 110px;
            font-size: 14.5px;
        }

        .qa-submit {
            height: 46px;
            font-size: 16px;
        }
    }
</style>

<section class="pb-card pb-sec" id="questions">
    <div class="pb-rhead">
        <div>
            <h2>Questions ({{ $qaCount }})</h2>
            <p>Have question about this product? Get specific details about this product from expert.</p>
        </div>

        @if ($qaLoggedIn)
            <button type="button" class="pb-wr" id="qa-open">Ask Question</button>
        @else
            <button type="button" class="pb-wr" id="qa-login">Ask Question</button>
        @endif
    </div>

    @if ($qaCount > 0)
        <div class="qa-list">
            @foreach ($qaList as $qa)
                <article class="qa-item">
                    <div class="qa-q">
                        <span class="qa-tag">Q</span>
                        <div>
                            <p class="qa-text">{!! nl2br(e($qa->question)) !!}</p>
                            <div class="qa-by">{{ $qa->customer_name }} · {{ $qa->created_at->format('F j, Y') }}</div>
                        </div>
                    </div>

                    @if (filled($qa->answer))
                        <div class="qa-ans">
                            <span class="qa-tag a">A</span>
                            <p class="qa-text">{!! nl2br(e($qa->answer)) !!}</p>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @else
        <div class="pb-empty">
            <svg viewBox="0 0 24 24">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                <path d="M8 10h.01M12 10h.01M16 10h.01" />
            </svg>
            <div>There are no questions asked yet. Be the first one to ask a question.</div>
        </div>
    @endif
</section>

@if ($qaLoggedIn)
    <div class="qa-modal" id="qa-modal" hidden role="dialog" aria-modal="true" aria-label="Ask your question">
        <div class="qa-back" data-qa-close></div>
        <div class="qa-sheet">
            <button type="button" class="qa-x" data-qa-close aria-label="Close">×</button>

            <div class="qa-prod">
                @if ($images->isNotEmpty())
                    <img src="{{ $images->first() }}" alt="">
                @endif
                <div>
                    <b class="notranslate" translate="no">{{ $product->name }}</b>
                    @if ($product->brand?->name)
                        <span>Brand: {{ $product->brand->name }}</span>
                    @endif
                    </div>
                    </div>

                    <h3>Ask Your Question</h3>
                    <label for="qa-text">Question<i>*</i></label>
                    <textarea id="qa-text" maxlength="1000" placeholder="Enter your question here"></textarea>
                    <div class="qa-err" id="qa-err"></div>
                    <button type="button" class="qa-submit" id="qa-submit">Submit</button>
                    </div>
                    </div>

                    <script>
                        (function () {
                            var modal = document.getElementById('qa-modal');
                            var text = document.getElementById('qa-text');
                            var err = document.getElementById('qa-err');
                            var submit = document.getElementById('qa-submit');

                            // Keep the pop-up outside the page layout so it always covers the whole screen.
                            document.body.appendChild(modal);

                            function open() { err.textContent = ''; modal.hidden = false; document.body.style.overflow = 'hidden'; text.focus(); }
                            function close() { modal.hidden = true; document.body.style.overflow = ''; }

                            document.getElementById('qa-open').addEventListener('click', open);
                            modal.querySelectorAll('[data-qa-close]').forEach(function (e) { e.addEventListener('click', close); });
                            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });

                            submit.addEventListener('click', function () {
                                err.textContent = '';

                                if (text.value.trim().length < 5) {
                                    err.textContent = 'Please write your question (at least 5 characters).';
                                    return;
                                }

                                submit.disabled = true;

                                fetch('{{ route('product-question.store') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ product_id: {{ $product->id }}, question: text.value })
                                })
                                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                                    .then(function (res) {
                                        submit.disabled = false;

                                        if (res.j && res.j.login) { window.location.href = res.j.login; return; }

                                        if (!res.ok) {
                                            err.textContent = (res.j.errors && res.j.errors.question && res.j.errors.question[0]) || res.j.message || 'Could not send your question.';
                                            return;
                                        }

                                        text.value = '';
                                        close();
                                        window.pdToast(res.j.message);
                                    })
                                    .catch(function () {
                                        submit.disabled = false;
                                        err.textContent = 'Something went wrong. Try again.';
                                    });
                            });
                        })();
                    </script>
@else
                        <script>
                            // Guests: remember this page, then go to login. After login they come back here.
                            document.getElementById('qa-login').addEventListener('click', function () {
                                fetch('{{ route('product-question.store') }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ product_id: {{ $product->id }} })
                                })
                                    .then(function (r) { return r.json(); })
                                    .then(function (j) { window.location.href = (j && j.login) ? j.login : '{{ route('login') }}'; })
                                    .catch(function () { window.location.href = '{{ route('login') }}'; });
                            });
                        </script>
                    @endif