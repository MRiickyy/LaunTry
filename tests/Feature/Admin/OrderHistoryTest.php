<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ServiceUnit;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\OrderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure guests are redirected from the order history page to login.
     */
    public function test_guest_is_redirected_to_login_when_accessing_order_history(): void
    {
        $response = $this->get(route('admin.orders.index'));

        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Ensure an admin can view order details on the history page.
     */
    public function test_admin_can_view_order_history(): void
    {
        $admin = User::factory()->admin()->create();

        $customer = Customer::factory()->create([
            'name' => 'Rina Kartika',
            'phone' => '0812-3456-7890',
        ]);

        $service = Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
        ]);

        $order = Order::factory()->for($customer)->create([
            'order_number' => 'LT-2026-9001',
            'subtotal' => 24500,
            'total_price' => 24500,
            'paid_amount' => 0,
            'status' => OrderStatus::Washing,
            'payment_status' => PaymentStatus::Unpaid,
        ]);

        $order->items()->create([
            'service_id' => $service->id,
            'service_name' => $service->name,
            'unit' => $service->unit->value,
            'quantity' => 3.5,
            'unit_price' => 7000,
            'subtotal' => 24500,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('Daftar Pesanan');
        $response->assertSee($order->order_number);
        $response->assertSee('Rina Kartika');
        $response->assertSee('0812-3456-7890');
        $response->assertSee('Cuci Kering Setrika Reguler');
        $response->assertSee('3.5 kg');
        $response->assertSee('Rp 24.500');
        $response->assertSee('Sisa Rp 24.500');
    }

    /**
     * Ensure every service item on a multi-item order is listed.
     */
    public function test_order_history_lists_all_service_items(): void
    {
        $admin = User::factory()->admin()->create();

        $order = Order::factory()->create([
            'subtotal' => 71500,
            'total_price' => 71500,
        ]);

        $bedCover = Service::factory()->create([
            'name' => 'Cuci Bed Cover',
            'unit' => ServiceUnit::Pcs,
            'price' => 35000,
        ]);

        $kiloan = Service::factory()->create([
            'name' => 'Cuci Kering Lipat',
            'unit' => ServiceUnit::Kg,
            'price' => 5500,
        ]);

        $order->items()->createMany([
            [
                'service_id' => $bedCover->id,
                'service_name' => $bedCover->name,
                'unit' => $bedCover->unit->value,
                'quantity' => 1,
                'unit_price' => 35000,
                'subtotal' => 35000,
            ],
            [
                'service_id' => $kiloan->id,
                'service_name' => $kiloan->name,
                'unit' => $kiloan->unit->value,
                'quantity' => 5,
                'unit_price' => 5500,
                'subtotal' => 27500,
            ],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('Cuci Bed Cover');
        $response->assertSee('Cuci Kering Lipat');
        $response->assertSee('1 pcs');
        $response->assertSee('5 kg');
    }

    /**
     * Ensure order history can be filtered by search, status, and payment.
     */
    public function test_order_history_can_be_filtered(): void
    {
        $admin = User::factory()->admin()->create();

        $rina = Customer::factory()->create(['name' => 'Rina Kartika']);
        $budi = Customer::factory()->create(['name' => 'Budi Santoso']);

        $service = Service::factory()->create();

        $matchingOrder = Order::factory()->for($rina)->create([
            'order_number' => 'LT-2026-9101',
            'status' => OrderStatus::Ready,
            'payment_status' => PaymentStatus::Unpaid,
        ]);

        $otherOrder = Order::factory()->for($budi)->create([
            'order_number' => 'LT-2026-9102',
            'status' => OrderStatus::Completed,
            'payment_status' => PaymentStatus::Paid,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', [
            'search' => 'Rina',
            'status' => OrderStatus::Ready->value,
            'payment' => PaymentStatus::Unpaid->value,
        ]));

        $response->assertOk();
        $response->assertSee($matchingOrder->order_number);
        $response->assertDontSee($otherOrder->order_number);
    }

    /**
     * Ensure order history can be searched by the customer phone number.
     */
    public function test_order_history_can_be_searched_by_customer_phone(): void
    {
        $admin = User::factory()->admin()->create();

        $customer = Customer::factory()->create(['phone' => '0812-9999-0000']);

        $matchingOrder = Order::factory()->for($customer)->create([
            'order_number' => 'LT-2026-9201',
        ]);

        $otherOrder = Order::factory()->create([
            'order_number' => 'LT-2026-9202',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', [
            'search' => '0812-9999-0000',
        ]));

        $response->assertOk();
        $response->assertSee($matchingOrder->order_number);
        $response->assertDontSee($otherOrder->order_number);
    }

    /**
     * Ensure the empty state is shown when no orders exist.
     */
    public function test_order_history_shows_an_empty_state(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('Belum ada pesanan');
    }

    /**
     * Ensure summary counts group orders into the correct workflow stages.
     */
    public function test_order_summary_counts_each_workflow_stage(): void
    {
        $admin = User::factory()->admin()->create();

        Order::factory()->create(['status' => OrderStatus::Received]);
        Order::factory()->create(['status' => OrderStatus::Washing]);
        Order::factory()->create(['status' => OrderStatus::Ready]);
        Order::factory()->create(['status' => OrderStatus::Completed]);
        Order::factory()->create(['status' => OrderStatus::Cancelled]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertViewHas('summary', fn (array $summary): bool => $summary === [
            'total' => 5,
            'in_progress' => 2,
            'ready' => 1,
            'completed' => 1,
            'cancelled' => 1,
        ]);
    }

    /**
     * Ensure sample orders are not seeded in production.
     */
    public function test_order_seeder_is_skipped_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('db:seed', [
            '--class' => OrderSeeder::class,
            '--force' => true,
        ])->assertSuccessful();

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('customers', 0);
    }
}
