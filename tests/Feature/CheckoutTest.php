<?php

namespace Tests\Feature;

use App\Mail\OrderMail;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use BuildsShop, RefreshDatabase;

    private const PLACE = 'http://localhost/checkout/place';

    /** Log in, fill the cart, choose the address; returns what the test needs. */
    private function ready(int $qty = 2, array $product = [], bool $coversCity = true): array
    {
        $shop = $this->makeCustomer($coversCity);
        $item = $this->makeProduct($shop['delivery'], $product);

        $this->actingAs($shop['customer'], 'customer');
        app(CartService::class)->add($item->id, 0, $qty);
        $this->withSession(['checkout.address_id' => $shop['address']->id]);

        return $shop + ['product' => $item];
    }

    private function payload(int $deliveryId): array
    {
        return ['delivery_type_id' => $deliveryId, 'payment_method' => 'cod', 'agree' => true];
    }

    public function test_customer_can_place_an_order(): void
    {
        Mail::fake();
        config(['sadik.order_alert_email' => 'alerts@example.com']);
        $s = $this->ready(qty: 2);

        $this->postJson(self::PLACE, $this->payload($s['delivery']->id))
            ->assertOk()
            ->assertJson(['ok' => true]);

        $order = Order::with('items')->firstOrFail();

        $this->assertSame($s['customer']->id, (int) $order->customer_id);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, (int) $order->items->first()->quantity);
        $this->assertEquals(1000, $order->items->first()->unit_price);
        $this->assertEquals(2000, $order->subtotal);
        $this->assertEquals(120, $order->shipping_total); // 60 per item x 2 items
        $this->assertEquals(2120, $order->total);          // 2000 + 120
        $this->assertSame('cod', $order->payment_method);
        $this->assertSame(1, $order->histories()->count());
    }

    public function test_cart_is_emptied_after_ordering(): void
    {
        Mail::fake();
        $s = $this->ready();

        $this->postJson(self::PLACE, $this->payload($s['delivery']->id))->assertOk();

        $this->assertSame(0, CartItem::where('customer_id', $s['customer']->id)->count());
    }

    public function test_customer_and_admin_emails_are_queued(): void
    {
        Mail::fake();
        config(['sadik.order_alert_email' => 'alerts@example.com']);
        $s = $this->ready();

        $this->postJson(self::PLACE, $this->payload($s['delivery']->id))->assertOk();

        Mail::assertQueued(OrderMail::class, fn ($m) => $m->hasTo('customer@example.com') && ! $m->forAdmin);
        Mail::assertQueued(OrderMail::class, fn ($m) => $m->hasTo('alerts@example.com') && $m->forAdmin);
    }

    public function test_out_of_stock_product_blocks_the_order(): void
    {
        Mail::fake();
        $s = $this->ready(product: ['stock_status' => 'out_of_stock']);

        $this->postJson(self::PLACE, $this->payload($s['delivery']->id))
            ->assertStatus(422)
            ->assertJsonFragment(['ok' => false]);

        $this->assertSame(0, Order::count());
        Mail::assertNothingQueued();
    }

    public function test_delivery_type_must_cover_the_address_city(): void
    {
        $s = $this->ready(coversCity: false);

        $this->postJson(self::PLACE, $this->payload($s['delivery']->id))
            ->assertStatus(422)
            ->assertJsonFragment(['ok' => false]);

        $this->assertSame(0, Order::count());
    }

    public function test_an_address_is_required(): void
    {
        $shop = $this->makeCustomer();
        $item = $this->makeProduct($shop['delivery']);
        $this->actingAs($shop['customer'], 'customer');
        app(CartService::class)->add($item->id, 0, 1);
        // no checkout.address_id in the session

        $this->postJson(self::PLACE, $this->payload($shop['delivery']->id))->assertStatus(422);

        $this->assertSame(0, Order::count());
    }

    public function test_empty_cart_cannot_be_ordered(): void
    {
        $shop = $this->makeCustomer();
        $this->actingAs($shop['customer'], 'customer');
        $this->withSession(['checkout.address_id' => $shop['address']->id]);

        $this->postJson(self::PLACE, $this->payload($shop['delivery']->id))->assertStatus(422);

        $this->assertSame(0, Order::count());
    }

    public function test_terms_must_be_accepted(): void
    {
        $s = $this->ready();

        $this->postJson(self::PLACE, ['agree' => false] + $this->payload($s['delivery']->id))
            ->assertStatus(422);

        $this->assertSame(0, Order::count());
    }

    public function test_guests_cannot_place_orders(): void
    {
        $this->postJson(self::PLACE, ['delivery_type_id' => 1, 'payment_method' => 'cod', 'agree' => true])
            ->assertStatus(401);

        $this->assertSame(0, Order::count());
    }
}
