<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_displays_laundry_almi_and_pickup_delivery_for_carpet_cleaning_only(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Laundry Almi');
        $response->assertSee('Antar-jemput khusus tersedia untuk cuci karpet.');
        $response->assertSee('Saya memerlukan layanan antar-jemput cuci karpet.');
        $response->assertSee('layanan antar-jemput tersedia khusus untuk cuci karpet.');
        $response->assertSee('© 2026 Laundry Almi. Semua Hak Dilindungi.');
    }
}
