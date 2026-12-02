<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class CouponDiscountTest extends TestCase
{
    use BuildsShop, RefreshDatabase;

    private const APPLY = 'http://localhost/cart/coupon';

    private const PLACE = 'http://localhost/checkout/place';

    /** Customer logged in with 2 x a 1000 Tk product (subtotal 2000, shipping 120). */
    private function ready(): array
    {
        Mail::fake();

        $shop = $this->makeCustomer();
        $item = $this->makeProduct($shop['delivery']);

        $this->actingAs($shop['customer'], 'customer');
        app(CartService::class)->add($item->id, 0, 2);
        $this->withSession(['checkout.address_id' => $shop['address']->id]);

        return $shop + ['product' => $item];
    }

    private function coupon(array $attrs): Coupon
    {
        return Coupon::unguarded(fn () => Coupon::create($attrs + [
            'code' => 'SAVE10',
            'type' => 'percentage',
            'amount' => 10,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]));
    }

    private function applyAndOrder(array $shop, string $code = 'SAVE10'): Order
    {
        $this->postJson(self::APPLY, ['code' => $code])->assertOk()->assertJson(['ok' => true]);

        $this->postJson(self::PLACE, [
            'delivery_type_id' => $shop['delivery']->id,
            'payment_method' => 'cod',
            'agree' => true,
        ])->assertOk();

        return Order::firstOrFail();
    }

    public function test_percentage_coupon_takes_a_percent_of_the_cart(): void
    {
        $shop = $this->ready();
        $this->coupon(['type' => 'percentage', 'amount' => 10]);

        $order = $this->applyAndOrder($shop);

        $this->assertSame('SAVE10', $order->coupon_code);
        $this->assertEquals(200, $order->coupon_discount);   // 10% of 2000
        $this->assertEquals(1920, $order->total);            // 2000 + 120 shipping - 200
    }

    public function test_flat_coupon_takes_a_fixed_amount(): void
    {
        $shop = $this->ready();
        $this->coupon(['type' => 'flat', 'amount' => 150]);

        $order = $this->applyAndOrder($shop);

        $this->assertEquals(150, $order->coupon_discount);
        $this->assertEquals(1970, $order->total);            // 2000 + 120 - 150
    }

    public function test_discount_never_goes_above_the_product_total(): void
    {
        $shop = $this->ready();
        $this->coupon(['type' => 'flat', 'amount' => 5000]);

        $order = $this->applyAndOrder($shop);

        $this->assertEquals(2000, $order->coupon_discount);  // capped at the 2000 line
        $this->assertEquals(120, $order->total);             // only shipping is left
    }

    public function test_coupon_code_is_not_case_sensitive(): void
    {
        $shop = $this->ready();
        $this->coupon(['code' => 'SAVE10']);

        $order = $this->applyAndOrder($shop, ' save10 ');

        $this->assertSame('SAVE10', $order->coupon_code);
    }

    public function test_coupon_for_other_products_is_rejected(): void
    {
        $this->ready();
        $this->coupon(['product_ids' => [999999]]);

        $this->postJson(self::APPLY, ['code' => 'SAVE10'])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'This coupon does not apply to the products in your cart.']);
    }

    public function test_coupon_for_the_cart_product_applies(): void
    {
        $shop = $this->ready();
        $this->coupon(['product_ids' => [$shop['product']->id]]);

        $order = $this->applyAndOrder($shop);

        $this->assertEquals(200, $order->coupon_discount);
    }
}
