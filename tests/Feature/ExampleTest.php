<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_home_page_loads(): void
    {
        $this->get('http://localhost/')->assertOk();
    }

    public function test_tests_use_the_test_database(): void
    {
        $this->assertSame('sadik_electronics_test', \DB::connection()->getDatabaseName());
    }
}
