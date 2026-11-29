<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public bool $forAdmin = false)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->forAdmin
            ? "New order {$this->order->code}"
            : "Your order {$this->order->code} is confirmed",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order');
    }
}
