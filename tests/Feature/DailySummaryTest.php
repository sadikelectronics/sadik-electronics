<?php

namespace Tests\Feature;

use App\Mail\DailySummaryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DailySummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_summary_is_emailed_to_the_owner(): void
    {
        Mail::fake();
        config(['sadik.order_alert_email' => 'owner@example.com']);

        $this->artisan('summary:daily')->assertExitCode(0);

        Mail::assertSent(DailySummaryMail::class, fn ($mail) => $mail->hasTo('owner@example.com'));
    }

    public function test_nothing_is_sent_without_a_recipient(): void
    {
        Mail::fake();
        config(['sadik.order_alert_email' => null]);

        $this->artisan('summary:daily')->assertExitCode(1);

        Mail::assertNothingSent();
    }
}
