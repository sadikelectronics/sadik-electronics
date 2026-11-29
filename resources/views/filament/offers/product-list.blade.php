@php
    $path = $getStatePath();
    $ids = collect($getState() ?? [])->map(fn($i) => (int) $i)->values();
    $products = $ids->isEmpty()
        ? collect()
        : \App\Models\Product::whereIn('id', $ids)->get()->keyBy('id');

    // Product thumbnail: first gallery item (Curator media id or URL). Adjust here if your product stores images differently.
    $thumb = function ($p) {
        $g = $p->gallery ?? null;
        $first = is_array($g) ? ($g[0] ?? null) : null;

        if (is_numeric($first)) {
            return \Awcodes\Curator\Models\Media::find($first)?->url;
        }

        return is_string($first) ? $first : null;
    };
@endphp

<style>
    .of-box {
        border: 1px solid rgba(128, 128, 128, .3);
        border-radius: 10px;
        overflow: hidden;
    }

    .of-box h4 {
        margin: 0;
        padding: 16px 20px;
        font-weight: 700;
        font-size: 1.05rem;
        border-bottom: 1px solid rgba(128, 128, 128, .3);
    }

    .of-box table {
        width: 100%;
        border-collapse: collapse;
    }

    .of-box th {
        text-align: left;
        padding: 12px 16px;
        font-weight: 600;
        font-size: .85rem;
        background: rgba(128, 128, 128, .12);
        border-right: 1px solid rgba(128, 128, 128, .25);
    }

    .of-box td {
        padding: 10px 16px;
        border-top: 1px solid rgba(128, 128, 128, .25);
        border-right: 1px solid rgba(128, 128, 128, .25);
        vertical-align: middle;
    }

    .of-box th:last-child,
    .of-box td:last-child {
        border-right: 0;
    }

    .of-box .of-handle {
        cursor: grab;
        text-align: center;
        opacity: .7;
        width: 56px;
    }

    .of-box img {
        width: 56px;
        height: 56px;
        object-fit: contain;
        background: #fff;
        border-radius: 4px;
        display: block;
    }

    .of-box .of-del {
        background: #ef4444;
        color: #fff;
        border: 0;
        border-radius: 6px;
        padding: 8px 10px;
        cursor: pointer;
        line-height: 0;
    }

    .of-box .of-del:hover {
        background: #dc2626;
    }

    .of-box .of-empty {
        padding: 22px 20px;
        opacity: .6;
    }
</style>

<div class="of-box">
    <h4>Product list</h4>

    <table>
        <thead>
            <tr>
                <th>Sort</th>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody x-sort="() => {
                const ids = Array.from($el.querySelectorAll('tr[data-id]')).map(r => parseInt(r.dataset.id));
                $wire.$set('{{ $path }}', ids);
            }">
            @forelse ($ids as $id)
            @php($p = $products->get($id))
            @continue(!$p)

            <tr data-id="{{ $id }}" x-sort:item="{{ $id }}" wire:key="of-row-{{ $id }}">
                <td class="of-handle" x-sort:handle>☰</td>
                <td>{{ $id }}</td>
                <td>
                    @if ($url = $thumb($p))
                        <img src="{{ $url }}" alt="">
                    @endif
                </td>
                <td>{{ $p->name }}</td>
                <td>
                    <button type="button" class="of-del" title="Remove"
                        x-on:click="$wire.$set('{{ $path }}', @js($ids->reject(fn($x) => $x === $id)->values()->all()))">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18" />
                            <path d="M8 6V4h8v2" />
                            <path d="M19 6l-1 14H6L5 6" />
                            <path d="M10 11v6M14 11v6" />
                        </svg>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="of-empty">No products added yet. Use "Search Product" above.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>