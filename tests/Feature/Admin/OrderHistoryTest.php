<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ServiceUnit;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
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

        $service = Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
        ]);

        $order = Order::factory()->for($service)->create([
            'order_number' => 'LT-2026-9001',
            'customer_name' => 'Rina Kartika',
            'customer_phone' => '0812-3456-7890',
            'quantity' => 3.5,
            'unit_price' => 7000,
            'total_price' => 24500,
            'status' => OrderStatus::Washing,
            'payment_status' => PaymentStatus::Unpaid,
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
    }

    /**
     * Ensure order history can be filtered by search, status, and payment.
     */
    public function test_order_history_can_be_filtered(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create();

        $matchingOrder = Order::factory()->for($service)->create([
            'order_number' => 'LT-2026-9101',
            'customer_name' => 'Rina Kartika',
            'status' => OrderStatus::Ready,
            'payment_status' => PaymentStatus::Unpaid,
        ]);

        $otherOrder = Order::factory()->for($service)->create([
            'order_number' => 'LT-2026-9102',
            'customer_name' => 'Budi Santoso',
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

        $service = Service::factory()->create();

        Order::factory()->for($service)->create(['status' => OrderStatus::Received]);
        Order::factory()->for($service)->create(['status' => OrderStatus::Washing]);
        Order::factory()->for($service)->create(['status' => OrderStatus::Ready]);
        Order::factory()->for($service)->create(['status' => OrderStatus::Completed]);
        Order::factory()->for($service)->create(['status' => OrderStatus::Cancelled]);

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
}
