<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_order_and_items()
    {
        $payload = [
            'items' => [
                ['id' => '1', 'name' => 'Nasi Campur Jawa', 'price' => 25000, 'quantity' => 2],
                ['id' => '2', 'name' => 'Soto Ayam', 'price' => 18000, 'quantity' => 1],
            ],
            'total' => 25000*2 + 18000*1,
        ];

        $response = $this->postJson('/checkout', $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 2);
    }
}
