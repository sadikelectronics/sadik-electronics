<div style="display:grid;gap:10px;font-size:14px">
    <div><b>Customer:</b> {{ $claim->customer?->name }} ({{ $claim->customer?->phone ?? $claim->customer?->email }})
    </div>
    @if ($claim->item)
        <div><b>Product:</b> {{ $claim->item->product_name }} × {{ $claim->item->quantity }}</div>
    @endif
    <div><b>Reason:</b> {{ $claim->reason }}</div>
    @if ($claim->details)
        <div><b>Details:</b><br>{!! nl2br(e($claim->details)) !!}</div>
    @endif
    @if ($media->count())
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            @foreach ($media as $m)
                <a href="{{ $m->url }}" target="_blank"><img src="{{ $m->url }}" alt=""
                        style="width:110px;height:110px;object-fit:cover;border-radius:6px"></a>
            @endforeach
        </div>
    @endif
    @if ($claim->admin_note)
        <div><b>Staff note:</b> {{ $claim->admin_note }}</div>
    @endif
</div>