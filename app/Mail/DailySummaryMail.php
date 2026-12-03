<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class DailySummaryMail extends Mailable
{
    public function __construct(public array $summary) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: config('app.name').' daily summary - '.$this->summary['label'],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.daily-summary');
    }
}
