<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_address_shows_the_styled_404(): void
    {
        $this->get('http://localhost/this-page-does-not-exist-123')
            ->assertNotFound()
            ->assertSee('find that page');
    }

    public function test_500_page_renders_on_its_own(): void
    {
        $this->view('errors.500')->assertSee('500')->assertSee('Try again');
    }

    public function test_503_page_renders_on_its_own(): void
    {
        $this->view('errors.503')->assertSee("We'll be right back", false);
    }
}
