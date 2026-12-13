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
    public function test_guests_are_sent_to_the_authentication_pages(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_public_module_pages_are_available_and_handover_records_require_admin_access(): void
    {
        foreach (['/items', '/reports', '/claims'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/handovers')->assertRedirect(route('login'));
    }
}
