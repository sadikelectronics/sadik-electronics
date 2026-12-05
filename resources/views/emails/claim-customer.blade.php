<div style="font-family:Arial,sans-serif;font-size:15px;color:#111827;max-width:560px">
    <h2 style="margin:0 0 12px">Hello {{ $claim->customer?->name }},</h2>
    <p>Your <b>{{ strtolower($claim->typeLabel()) }}</b> for order <b>{{ $claim->order->code }}</b>
        @if ($claim->item) ({{ $claim->item->product_name }}) @endif
        has been <b>{{ $claim->status }}</b>.
    </p>
    @if ($claim->admin_note)
        <p><b>Our note:</b><br>{!! nl2br(e($claim->admin_note)) !!}</p>
    @endif
    @if ($claim->status === 'approved' && $claim->type !== 'cancel')
        <p>Our team will contact you shortly to arrange the next step.</p>
    @endif
    <p>Thank you for shopping with Sadik Electronics.</p>
</div>