<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    private const APPLY = 'http://localhost/cart/coupon';

    private function loggedInWithCart(): void
    {
        $shop = $this->makeCustomer();
        $item = $this->makeProduct($shop['delivery']);
        $this->actingAs($shop['customer'], 'customer');
        app(CartService::class)->add($item->id, 0, 1);
    }

    private function coupon(string $code, string $starts, string $ends): void
    {
        Coupon::unguarded(fn () => Coupon::create([
            'code' => $code,
            'amount' => 10,
            'starts_at' => now()->modify($starts),
            'ends_at' => now()->modify($ends),
        ]));
    }

    public function test_expired_coupon_is_rejected(): void
    {
        $this->loggedInWithCart();
        $this->coupon('OLD10', '-10 days', '-1 day');

        $this->postJson(self::APPLY, ['code' => 'OLD10'])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'This coupon has expired.']);
    }

    public function test_coupon_that_has_not_started_is_rejected(): void
    {
        $this->loggedInWithCart();
        $this->coupon('SOON10', '+1 day', '+10 days');

        $this->postJson(self::APPLY, ['code' => 'SOON10'])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'This coupon is not active yet.']);
    }

    public function test_unknown_coupon_is_rejected(): void
    {
        $this->loggedInWithCart();

        $this->postJson(self::APPLY, ['code' => 'NOPE'])
            ->assertStatus(422)
            ->assertJsonFragment(['message' => 'Invalid discount code.']);
    }

    public function test_guest_must_log_in_to_use_a_coupon(): void
    {
        $this->postJson(self::APPLY, ['code' => 'ANY'])->assertStatus(401);
    }
}
