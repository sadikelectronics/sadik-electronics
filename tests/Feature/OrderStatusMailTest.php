<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\OrderStatusMail;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderStatusMailTest extends TestCase
{
    use RefreshDatabase;

    private function order(?string $email = 'buyer@example.com'): Order
    {
        $customer = Customer::unguarded(fn () => Customer::create([
            'name' => 'Buyer',
            'phone' => '01711111111',
            'email' => $email,
            'password' => 'secret-password',
        ]));

        return Order::unguarded(fn () => Order::create([
            'code' => 'T'.random_int(1000, 9999),
            'customer_id' => $customer->id,
            'status' => OrderStatus::Processing,
        ]));
    }

    public function test_customer_is_emailed_when_order_is_delivered(): void
    {
        Mail::fake();
        $order = $this->order();

        $order->update(['status' => OrderStatus::Delivered]);

        Mail::assertQueued(OrderStatusMail::class, fn ($m) => $m->hasTo('buyer@example.com'));
    }

    public function test_internal_steps_do_not_send_email(): void
    {
        Mail::fake();
        $order = $this->order();

        $order->update(['status' => OrderStatus::PreparedForDelivery]);

        Mail::assertNothingQueued();
    }

    public function test_no_email_when_customer_has_no_address(): void
    {
        Mail::fake();
        $order = $this->order(email: null);

        $order->update(['status' => OrderStatus::Confirmed]);

        Mail::assertNothingQueued();
    }

    public function test_saving_without_a_status_change_sends_nothing(): void
    {
        Mail::fake();
        $order = $this->order();
        $order->update(['status' => OrderStatus::Cancelled]);

        Mail::fake(); // reset, then save again with the same status
        $order->update(['status' => OrderStatus::Cancelled]);

        Mail::assertNothingQueued();
    }
}
