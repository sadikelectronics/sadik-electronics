<div style="font-family:Arial,sans-serif;font-size:15px;color:#111827;max-width:560px">
    <h2 style="margin:0 0 12px">New {{ strtolower($claim->typeLabel()) }}</h2>
    <p><b>Order:</b> {{ $claim->order->code }}<br>
        <b>Customer:</b> {{ $claim->customer?->name }} ({{ $claim->customer?->phone ?? $claim->customer?->email }})<br>
        @if ($claim->item)<b>Product:</b> {{ $claim->item->product_name }} × {{ $claim->item->quantity }}<br>@endif
        <b>Reason:</b> {{ $claim->reason }}
    </p>
    @if ($claim->details)
        <p><b>Details:</b><br>{!! nl2br(e($claim->details)) !!}</p>
    @endif
    @if (!empty($claim->images))
        <p>{{ count($claim->images) }} photo(s) attached — open the request in admin to view them.</p>
    @endif
    <p><a href="{{ rtrim(config('app.url'), '/') }}">Open the admin panel</a> → Order Manage → Requests &amp; Claims.
    </p>
</div>