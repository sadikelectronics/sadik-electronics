<?php

namespace App\Mail;

use App\Models\OrderClaim;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ClaimStaffMail extends Mailable
{
    public function __construct(public OrderClaim $claim) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New '.strtolower($this->claim->typeLabel()).' — order '.$this->claim->order->code,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.claim-staff');
    }
}
