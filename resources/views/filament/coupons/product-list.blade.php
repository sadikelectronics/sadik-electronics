@php
    $ids = collect($rows)->pluck('id')->values();
@endphp

<div style="border:1px solid rgba(128,128,128,.28);border-radius:12px;overflow:hidden">
    <div
        style="display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid rgba(128,128,128,.28)">
        <strong style="font-size:16px">Product list</strong>
        <button type="button" x-on:click="$wire.set('data.product_ids', [])"
            style="border:1px solid rgba(128,128,128,.4);border-radius:8px;padding:6px 14px;font-size:13px;cursor:pointer;background:transparent;color:inherit">
            Remove All
        </button>
    </div>

    <table style="width:100%;border-collapse:collapse;font-size:14px">
        <thead>
            <tr style="background:rgba(128,128,128,.08);text-align:left">
                <th style="padding:12px 20px;width:90px">ID</th>
                <th style="padding:12px 20px;width:130px">Image</th>
                <th style="padding:12px 20px">Name</th>
                <th style="padding:12px 20px;width:120px;text-align:center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr style="border-top:1px solid rgba(128,128,128,.2)">
                    <td style="padding:10px 20px">{{ $row['id'] }}</td>
                    <td style="padding:10px 20px">
                        @if ($row['thumb'])
                            <img src="{{ $row['thumb'] }}" alt=""
                                style="width:56px;height:56px;object-fit:contain;background:#fff;border-radius:4px">
                        @endif
                    </td>
                    <td style="padding:10px 20px">{{ $row['name'] }}</td>
                    <td style="padding:10px 20px;text-align:center">
                        <button type="button"
                            x-on:click="$wire.set('data.product_ids', @js($ids->reject(fn($i) => $i === $row['id'])->values()->all()))"
                            style="background:#DC3545;color:#fff;border:0;border-radius:6px;width:36px;height:34px;cursor:pointer"
                            aria-label="Remove">🗑</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding:36px 20px;text-align:center;opacity:.6">No data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>