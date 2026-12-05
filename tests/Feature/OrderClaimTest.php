<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\ClaimStaffMail;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderClaim;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderClaimTest extends TestCase
{
    use RefreshDatabase;

    private function customer(string $suffix = '1'): Customer
    {
        return Customer::forceCreate([
            'name' => 'Test Customer '.$suffix,
            'email' => "customer{$suffix}@example.com",
            'phone' => '0170000000'.$suffix,
            'password' => bcrypt('secret-password'),
        ]);
    }

    private function order(Customer $customer, OrderStatus $status): Order
    {
        $order = Order::forceCreate([
            'code' => 'SE'.random_int(100000, 999999),
            'status' => $status,
            'customer_id' => $customer->id,
            'billing' => ['name' => $customer->name],
            'shipping' => ['name' => $customer->name],
            'subtotal' => 1000,
            'shipping_total' => 0,
            'discount' => 0,
            'total' => 1000,
        ]);

        OrderItem::forceCreate([
            'order_id' => $order->id,
            'product_name' => 'Test Product',
            'quantity' => 1,
            'unit_price' => 1000,
        ]);

        return $order->fresh('items');
    }

    public function test_customer_can_request_cancel_and_staff_is_emailed(): void
    {
        Mail::fake();
        config(['sadik.order_alert_email' => 'owner@example.com']);

        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::Confirmed);

        $this->actingAs($customer, 'customer')
            ->post(route('account.orders.cancel', $order->code), ['reason' => 'Ordered by mistake'])
            ->assertSessionHas('claim_status');

        $this->assertDatabaseHas('order_claims', [
            'order_id' => $order->id,
            'type' => 'cancel',
            'status' => 'pending',
        ]);
        $this->assertSame(1, $order->histories()->count());

        Mail::assertSent(ClaimStaffMail::class, fn ($m) => $m->hasTo('owner@example.com'));
    }

    public function test_cancel_is_refused_once_the_order_is_in_delivery(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::InDelivery);

        $this->actingAs($customer, 'customer')
            ->post(route('account.orders.cancel', $order->code), ['reason' => 'Ordered by mistake'])
            ->assertSessionHas('claim_error');

        $this->assertDatabaseCount('order_claims', 0);
    }

    public function test_second_cancel_request_is_not_allowed_while_one_is_pending(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::Processing);

        $this->actingAs($customer, 'customer');
        $this->post(route('account.orders.cancel', $order->code), ['reason' => 'Ordered by mistake']);
        $this->post(route('account.orders.cancel', $order->code), ['reason' => 'Ordered by mistake']);

        $this->assertSame(1, OrderClaim::count());
    }

    public function test_cannot_cancel_someone_elses_order(): void
    {
        $owner = $this->customer('1');
        $other = $this->customer('2');
        $order = $this->order($owner, OrderStatus::Confirmed);

        $this->actingAs($other, 'customer')
            ->post(route('account.orders.cancel', $order->code), ['reason' => 'Ordered by mistake'])
            ->assertNotFound();

        $this->assertDatabaseCount('order_claims', 0);
    }

    public function test_cancel_needs_a_valid_reason(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::Confirmed);

        $this->actingAs($customer, 'customer')
            ->post(route('account.orders.cancel', $order->code), ['reason' => 'made up reason'])
            ->assertSessionHasErrors('reason', errorBag: 'claim');

        $this->assertDatabaseCount('order_claims', 0);
    }

    public function test_customer_can_claim_a_delivered_order_item(): void
    {
        Mail::fake();
        config(['sadik.order_alert_email' => 'owner@example.com']);

        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::Delivered);
        $item = $order->items->first();

        $this->actingAs($customer, 'customer')
            ->post(route('account.orders.claim', $order->code), [
                'order_item_id' => $item->id,
                'type' => 'warranty',
                'reason' => 'Not working / dead',
                'details' => 'It does not switch on at all.',
            ])
            ->assertSessionHas('claim_status');

        $this->assertDatabaseHas('order_claims', [
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'type' => 'warranty',
            'status' => 'pending',
        ]);

        Mail::assertSent(ClaimStaffMail::class);
    }

    public function test_claim_is_refused_for_an_order_that_is_not_delivered(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::Confirmed);

        $this->actingAs($customer, 'customer')
            ->post(route('account.orders.claim', $order->code), [
                'order_item_id' => $order->items->first()->id,
                'type' => 'return',
                'reason' => 'Changed my mind',
                'details' => 'I no longer want this product.',
            ])
            ->assertSessionHas('claim_error');

        $this->assertDatabaseCount('order_claims', 0);
    }

    public function test_claim_reason_must_match_the_type(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, OrderStatus::Delivered);

        $this->actingAs($customer, 'customer')
            ->post(route('account.orders.claim', $order->code), [
                'order_item_id' => $order->items->first()->id,
                'type' => 'warranty',
                'reason' => 'Changed my mind', // a return reason, not a warranty one
                'details' => 'Wrong reason for this type.',
            ])
            ->assertSessionHasErrors('reason', errorBag: 'return');

        $this->assertDatabaseCount('order_claims', 0);
    }

    public function test_order_page_shows_the_cancel_form_only_when_allowed(): void
    {
        $customer = $this->customer();
        $open = $this->order($customer, OrderStatus::Confirmed);
        $shipped = $this->order($customer, OrderStatus::InDelivery);

        $this->actingAs($customer, 'customer');

        $this->get(route('account.orders.show', $open->code))->assertOk()->assertSee('Request to cancel this order');
        $this->get(route('account.orders.show', $shipped->code))->assertOk()->assertDontSee('Request to cancel this order');
    }
}
