<?php

namespace Tests\Feature\Admin;

use App\Enums\ServiceUnit;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure the dashboard lists recent orders with their customer and items.
     */
    public function test_dashboard_shows_recent_orders_with_customer_and_items(): void
    {
        $admin = User::factory()->admin()->create();

        $customer = Customer::factory()->create(['name' => 'Rina Kartika']);

        $service = Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
        ]);

        $order = Order::factory()->for($customer)->create([
            'order_number' => 'LT-2026-9301',
            'subtotal' => 24500,
            'total_price' => 24500,
            'received_at' => now(),
        ]);

        $order->items()->create([
            'service_id' => $service->id,
            'service_name' => $service->name,
            'unit' => $service->unit->value,
            'quantity' => 3.5,
            'unit_price' => 7000,
            'subtotal' => 24500,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Rina Kartika');
        $response->assertSee('LT-2026-9301');
        $response->assertSee('Cuci Kering Setrika Reguler');
        $response->assertSee('3.5 kg');
        $response->assertSee('Rp 24.500');
    }
}
