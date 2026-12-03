@php
$reviewName = auth('customer')->user()->name;
@endphp

<style>
    dialog.pm { border: 0; border-radius: 14px; padding: 0; width: min(640px, 94vw); max-height: 92vh; overflow: auto; color: var(--text); }
    dialog.pm::backdrop { background: rgba(15, 23, 42, .55); }
    .pm-head { display: flex; align-items: center; gap: 16px; padding: 20px 24px; border-bottom: 1px solid var(--border); }
    .pm-thumb { width: 76px; height: 76px; flex-shrink: 0; border: 1px solid var(--border); border-radius: 10px; display: grid; place-items: center; overflow: hidden; background: #fff; }
    .pm-thumb img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .pm-title { flex: 1; min-width: 0; }
    .pm-title h3 { margin: 0 0 4px; font: 600 19px/1.35 'Plus Jakarta Sans', sans-serif; }
    .pm-title span { color: var(--muted); font-size: 14.5px; }
    .pm-close { flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; border: 0; background: #8B95A5; color: #fff; font-size: 22px; line-height: 1; cursor: pointer; }
    .pm-close:hover { background: #6B7280; }
    .pm-body { padding: 22px 24px 24px; }
    .pm-label { display: block; font: 600 15px Inter, sans-serif; margin-bottom: 10px; }
    .pm-label i { color: #DC2626; font-style: normal; }
    .pm-stars { display: flex; align-items: center; gap: 4px; margin-bottom: 20px; }
    .pm-stars button { background: none; border: 0; padding: 2px; cursor: pointer; line-height: 0; }
    .pm-stars svg { width: 38px; height: 38px; fill: #E5E7EB; stroke: #E5E7EB; stroke-width: 1; stroke-linejoin: round; transition: transform .1s; }
    .pm-stars button:hover svg { transform: scale(1.12); }
    .pm-stars button.on svg { fill: #FBBF24; stroke: #FBBF24; }
    .pm-stars .t { margin-left: 14px; font-size: 15.5px; }
    .pm-field { margin-bottom: 18px; }
    .pm-field input[type=text] { width: 100%; height: 48px; padding: 0 14px; border: 0; border-radius: 8px; background: #F1F1F1; color: var(--muted); font: 15px Inter, sans-serif; }
    .pm-field textarea { width: 100%; min-height: 170px; padding: 14px; border: 1px solid transparent; border-radius: 8px; background: #E9E9E9; font: 15.5px Inter, sans-serif; resize: vertical; color: var(--text); }
    .pm-field textarea:focus { outline: 0; border-color: var(--primary); background: #fff; }
    .pm-previews { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
    .pm-previews .p { position: relative; width: 72px; height: 72px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border); }
    .pm-previews img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pm-previews button { position: absolute; top: 2px; right: 2px; width: 20px; height: 20px; border: 0; border-radius: 50%; background: rgba(0,0,0,.65); color: #fff; cursor: pointer; font-size: 12px; line-height: 1; }
    .pm-hint { color: var(--muted); font-size: 12.5px; margin: -6px 0 14px; }
    .pm-actions { display: flex; gap: 14px; }
    .pm-actions button { flex: 1; height: 54px; border: 0; border-radius: 8px; color: #fff; font: 600 18px 'Plus Jakarta Sans', sans-serif; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .pm-add { background: #525252; }
    .pm-add:hover { background: #3F3F3F; }
    .pm-submit { background: var(--primary); }
    .pm-submit:hover { background: var(--secondary); }
    .pm-actions svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
    .pm-errors { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; border-radius: 8px; padding: 10px 14px; margin-bottom: 16px; font-size: 13.5px; }
    .pm-errors ul { margin: 0; padding-left: 18px; }
    @media (max-width: 520px) { .pm-actions button { font-size: 15px; } }
</style>

<dialog class="pm" id="pm-modal">
    <div class="pm-head">
        <div class="pm-thumb">
            @if ($images->isNotEmpty())
                <img src="{{ $images->first() }}" alt="">
            @endif
        </div>
        <div class="pm-title">
            <h3 class="notranslate" translate="no">{{ $product->name }}</h3>
            @if ($product->brand?->name)<span>Brand: {{ $product->brand->name }}</span>@endif
        </div>
        <button type="button" class="pm-close" aria-label="Close" onclick="document.getElementById('pm-modal').close()">×</button>
    </div>

    <form method="POST" action="{{ route('account.reviews.store') }}" enctype="multipart/form-data" class="pm-body" novalidate>
        @csrf
        <input type="hidden" name="order_item_id" value="{{ $reviewItemId }}">
        <input type="hidden" name="from" value="product">
        <input type="hidden" name="rating" id="pm-rating" value="5">

        @if ($errors->review->any())
            <div class="pm-errors">
                <ul>@foreach ($errors->review->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <span class="pm-label">Select Your Product Rating<i>*</i></span>
        <div class="pm-stars" id="pm-stars">
            @for ($i = 1; $i <= 5; $i++)
                <button type="button" data-v="{{ $i }}" aria-label="{{ $i }} star">
                    <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </button>
            @endfor
            <span class="t" id="pm-rate-text">Very Good</span>
        </div>

        <div class="pm-field">
            <span class="pm-label">Your name <i>*</i></span>
            <input type="text" value="{{ $reviewName }}" readonly>
        </div>

        <div class="pm-field">
            <span class="pm-label">Your review <i>*</i></span>
            <textarea name="comment" id="pm-comment" placeholder="Please share your feedback">{{ old('comment') }}</textarea>
        </div>

        <div class="pm-previews" id="pm-previews"></div>
        <input type="file" id="pm-images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple hidden>
        <div class="pm-hint">Up to 5 photos, JPG / PNG / WEBP, 1 MB each.</div>

        <div class="pm-actions">
            <button type="button" class="pm-add" id="pm-add">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="9" cy="9" r="2" />
                    <path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21" />
                </svg>
                Add Images
            </button>
            <button type="submit" class="pm-submit">Submit Review</button>
        </div>
        </form>
        </dialog>

        <script>
            (function () {
                var modal = document.getElementById('pm-modal');
                var rating = document.getElementById('pm-rating');
                var rateText = document.getElementById('pm-rate-text');
                var stars = document.querySelectorAll('#pm-stars button');
                var input = document.getElementById('pm-images');
                var previews = document.getElementById('pm-previews');
                var labels = ['', 'Very Bad', 'Bad', 'Okay', 'Good', 'Very Good'];
                var files = [];

                function setRating(v) {
                    v = parseInt(v, 10) || 5;
                    rating.value = v;
                    rateText.textContent = labels[v];
                    stars.forEach(function (b) { b.classList.toggle('on', parseInt(b.dataset.v, 10) <= v); });
                }
                stars.forEach(function (b) { b.addEventListener('click', function () { setRating(b.dataset.v); }); });

                function render() {
                    var dt = new DataTransfer();
                    files.forEach(function (f) { dt.items.add(f); });
                    input.files = dt.files;

                    previews.innerHTML = '';
                    files.forEach(function (f, i) {
                        var wrap = document.createElement('div'); wrap.className = 'p';
                        var img = document.createElement('img'); img.src = URL.createObjectURL(f);
                        var rm = document.createElement('button'); rm.type = 'button'; rm.textContent = '×';
                        rm.addEventListener('click', function () { files.splice(i, 1); render(); });
                        wrap.appendChild(img); wrap.appendChild(rm);
                        previews.appendChild(wrap);
                    });
                }

                document.getElementById('pm-add').addEventListener('click', function () { input.click(); });
                input.addEventListener('change', function () {
                    Array.prototype.forEach.call(input.files, function (f) {
                        if (files.length >= 5) return;
                        if (f.size > 1 * 1024 * 1024) { alert(f.name + ' is larger than 1 MB.'); return; }
                        files.push(f);
                    });
                    render();
                });

                window.pbOpenReview = function (opts) {
                    opts = opts || {};
                    setRating(opts.rating || 5);
                    document.getElementById('pm-comment').value = opts.comment || '';
                    files = [];
                    render();
                    modal.showModal();
                };

                        @if ($errors->review->any())
                            window.addEventListener('load', function () {
                                window.pbOpenReview({ rating: @json(old('rating', 5)), comment: @json(old('comment')) });
                            });
                        @endif
            })();
                </script>
