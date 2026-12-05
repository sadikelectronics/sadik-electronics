<?php

namespace App\Mail;

use App\Models\OrderClaim;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ClaimCustomerMail extends Mailable
{
    public function __construct(public OrderClaim $claim) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your '.strtolower($this->claim->typeLabel()).' for order '.$this->claim->order->code.' was '.$this->claim->status,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.claim-customer');
    }
}
