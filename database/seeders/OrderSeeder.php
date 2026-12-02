<?php

namespace Database\Seeders;

use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Models\City;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::first();
        $product = Product::first();
        $city = City::first();
        $area = $city?->areas()->first();

        $samples = [
            ['Arfim', '01780010986', 'Jossor airport kolonimor bazaar faruk city', OrderSource::Manual, OrderStatus::Processing, 0],
            ['Robin', '01759975455', 'Lamchori village, Taltola Bazar, Chatkhil', OrderSource::Manual, OrderStatus::PendingPayment, 500],
            ['Tazul Azam', '01715601888', '823/1, West Kazipara, Mirpur', OrderSource::Website, OrderStatus::Cancelled, 0],
        ];

        foreach ($samples as [$name, $phone, $address, $source, $status, $installation]) {
            $person = [
                'name' => $name,
                'email' => null,
                'phone' => $phone,
                'division_id' => $city?->division_id,
                'city_id' => $city?->id,
                'area_id' => $area?->id,
                'post_code' => null,
                'address_1' => $address,
                'address_2' => null,
            ];

            $order = Order::create([
                'code' => Order::generateCode(),
                'source' => $source,
                'status' => $status,
                'care_by' => $staff?->id,
                'billing' => $person,
                'shipping' => $person,
                'shipping_city_id' => $city?->id,
                'shipping_area_id' => $area?->id,
                'shipping_total' => 250,
            ]);

            $order->items()->create([
                'product_id' => $product?->id,
                'product_name' => $product?->name ?? 'Sample product',
                'sku' => $product?->sku,
                'unit_price' => $product?->regular_price ?? 12990,
                'quantity' => 1,
                'installation_name' => $installation > 0 ? 'Installation Inside Dhaka Metro' : null,
                'installation_charge' => $installation,
            ]);

            $order->recalculate();
        }
    }
}
