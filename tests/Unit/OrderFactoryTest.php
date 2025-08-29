<?php

namespace Tests\Unit;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFactoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Run migrations for the test database
        $this->artisan('migrate');
    }

    /** @test */
    public function it_can_create_an_order_using_factory()
    {
        $order = Order::factory()->create();
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
        ]);
    }
}
