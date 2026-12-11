<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_dashboard_and_module_pages_are_available(): void
    {
        foreach (['/dashboard', '/items', '/reports', '/claims', '/handovers'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
