<?php

namespace Tests\Concerns;

use App\Models\Area;
use App\Models\Brand;
use App\Models\City;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\DeliveryType;
use App\Models\Division;
use App\Models\Product;

trait BuildsShop
{
    /** A customer with an address, plus a delivery type that covers that address. */
    protected function makeCustomer(bool $coversCity = true): array
    {
        $division = Division::unguarded(fn () => Division::firstOrCreate(['name' => 'Dhaka']));
        $city = City::unguarded(fn () => City::firstOrCreate(['division_id' => $division->id, 'name' => 'Test City']));
        $area = Area::unguarded(fn () => Area::firstOrCreate(['city_id' => $city->id, 'name' => 'Test Area']));

        $delivery = DeliveryType::unguarded(fn () => DeliveryType::create([
            'name' => 'Test Delivery '.uniqid(),
            'status' => 'active',
        ]));

        if ($coversCity) {
            $delivery->cities()->attach($city->id);
        }

        $customer = Customer::unguarded(fn () => Customer::create([
            'name' => 'Test Customer',
            'phone' => '01712345678',
            'email' => 'customer@example.com',
            'password' => 'secret-password',
        ]));

        $address = CustomerAddress::unguarded(fn () => CustomerAddress::create([
            'customer_id' => $customer->id,
            'label' => 'home',
            'name' => 'Test Customer',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2',
            'division_id' => $division->id,
            'city_id' => $city->id,
            'area_id' => $area->id,
        ]));

        return compact('customer', 'address', 'delivery', 'city');
    }

    /** A published product that can be delivered with the given delivery type. */
    protected function makeProduct(DeliveryType $delivery, array $overrides = []): Product
    {
        static $n = 0;
        $n++;

        $brand = Brand::unguarded(fn () => Brand::firstOrCreate(
            ['slug' => 'test-brand'],
            ['name' => 'Test Brand']
        ));

        return Product::unguarded(fn () => Product::create($overrides + [
            'brand_id' => $brand->id,
            'name' => "Test Product $n",
            'slug' => "test-product-$n",
            'product_type' => 'simple',
            'status' => 'published',
            'regular_price' => 1000,
            'stock_status' => 'in_stock',
            'stock_count' => 10,
            'delivery_charges' => [(string) $delivery->id => ['enabled' => true, 'charge' => 60]],
        ]));
    }
}
