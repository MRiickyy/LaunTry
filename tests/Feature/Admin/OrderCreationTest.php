<?php

namespace Tests\Feature\Admin;

use App\Enums\DiscountType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ServiceUnit;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure guests are redirected to login from the order form and store endpoint.
     */
    public function test_guest_is_redirected_to_login_when_accessing_order_form(): void
    {
        $this->get(route('admin.orders.create'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.orders.store'), [])
            ->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * Ensure the order form shows active services and registered customers only.
     */
    public function test_admin_can_view_the_order_form_with_active_services_and_customers(): void
    {
        $admin = User::factory()->admin()->create();

        Customer::factory()->create([
            'name' => 'Rina Kartika',
            'phone' => '0812-3456-7890',
        ]);

        Service::factory()->create([
            'name' => 'Cuci Kiloan Reguler',
            'is_active' => true,
        ]);

        Service::factory()->inactive()->create([
            'name' => 'Layanan Nonaktif Tes',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.create'));

        $response->assertOk();
        $response->assertSee('Pesanan Baru');
        $response->assertSee('Cuci Kiloan Reguler');
        $response->assertSee('Rina Kartika');
        $response->assertSee('Tambah item');
        $response->assertSee('Dibayar sekarang (DP)');
        $response->assertDontSee('Layanan Nonaktif Tes');
    }

    /**
     * Ensure an order for a registered customer stores multi-item totals, percent discount, and a DP payment.
     */
    public function test_admin_can_create_an_order_for_a_registered_customer_with_multiple_items(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();

        $wash = Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
            'min_quantity' => 2,
            'estimated_hours' => 48,
        ]);

        $fold = Service::factory()->create([
            'name' => 'Cuci Kering Lipat',
            'unit' => ServiceUnit::Pcs,
            'price' => 15000,
            'min_quantity' => 1,
            'estimated_hours' => 24,
        ]);

        $expectedNumber = 'LDY-'.now()->format('Ymd').'-001';

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $wash->id, 'quantity' => 3.5],
                ['service_id' => $fold->id, 'quantity' => 2],
            ],
            'discount_type' => DiscountType::Percent->value,
            'discount_value' => 10,
            'delivery_fee' => 5000,
            'paid_amount' => 20000,
            'notes' => 'Pisahkan pakaian putih.',
        ]));

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('status', "Pesanan {$expectedNumber} berhasil dibuat.");

        $this->assertDatabaseHas('orders', [
            'order_number' => $expectedNumber,
            'customer_id' => $customer->id,
            'subtotal' => 54500,
            'discount_type' => DiscountType::Percent->value,
            'discount_value' => 10,
            'discount_amount' => 5450,
            'delivery_fee' => 5000,
            'total_price' => 54050,
            'paid_amount' => 20000,
            'status' => OrderStatus::Received->value,
            'payment_status' => PaymentStatus::PartiallyPaid->value,
            'created_by' => $admin->id,
        ]);

        $order = Order::query()->where('order_number', $expectedNumber)->firstOrFail();

        $this->assertSame(2, $order->items()->count());
        $this->assertTrue(
            $order->estimated_completed_at->equalTo($order->received_at->copy()->addHours(48)),
            'Estimated completion should use the longest service duration.',
        );

        $washItem = $order->items->firstWhere('service_id', $wash->id);

        $this->assertNotNull($washItem);
        $this->assertSame($wash->name, $washItem->service_name);
        $this->assertEquals(3.5, (float) $washItem->quantity);
        $this->assertSame(7000, $washItem->unit_price);
        $this->assertSame(24500, $washItem->subtotal);

        $wash->update(['price' => 9999]);

        $this->assertSame(7000, $washItem->fresh()->unit_price);
    }

    /**
     * Ensure a walk-in customer can be registered inline with fixed discount, full payment, and a manual estimate.
     */
    public function test_admin_can_create_an_order_with_a_new_customer_in_the_same_form(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
            'min_quantity' => 1,
            'estimated_hours' => 48,
        ]);

        $manualEstimate = now()->addHours(72)->startOfSecond();

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_mode' => 'new',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '0813-2211-3344',
            'customer_address' => 'Jl. Merdeka No. 10',
            'customer_notes' => 'Pelanggan prioritas.',
            'items' => [
                ['service_id' => $service->id, 'quantity' => 2],
            ],
            'discount_type' => DiscountType::Fixed->value,
            'discount_value' => 4000,
            'paid_amount' => 10000,
            'estimated_completed_at' => $manualEstimate->format('Y-m-d H:i:s'),
        ]));

        $response->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseHas('customers', [
            'name' => 'Budi Santoso',
            'phone' => '0813-2211-3344',
            'address' => 'Jl. Merdeka No. 10',
            'notes' => 'Pelanggan prioritas.',
        ]);

        $order = Order::query()->firstOrFail();
        $customer = Customer::query()->where('name', 'Budi Santoso')->firstOrFail();

        $this->assertSame($customer->id, $order->customer_id);
        $this->assertSame(14000, $order->subtotal);
        $this->assertSame(DiscountType::Fixed, $order->discount_type);
        $this->assertSame(4000, $order->discount_amount);
        $this->assertSame(10000, $order->total_price);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertTrue($order->estimated_completed_at->equalTo($manualEstimate));
    }

    /**
     * Ensure receipt numbers increment sequentially for orders created on the same day.
     */
    public function test_receipt_numbers_increment_sequentially_within_the_same_day(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();
        $service = Service::factory()->create([
            'price' => 5000,
            'min_quantity' => 1,
            'estimated_hours' => 24,
        ]);

        $payload = $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1],
            ],
        ]);

        $this->actingAs($admin)->post(route('admin.orders.store'), $payload)->assertRedirect(route('admin.orders.index'));
        $this->actingAs($admin)->post(route('admin.orders.store'), $payload)->assertRedirect(route('admin.orders.index'));

        $prefix = 'LDY-'.now()->format('Ymd').'-';

        $this->assertDatabaseHas('orders', ['order_number' => $prefix.'001']);
        $this->assertDatabaseHas('orders', ['order_number' => $prefix.'002']);
        $this->assertSame(2, Order::count());
    }

    /**
     * Ensure an item quantity below the service minimum is rejected.
     */
    public function test_order_creation_rejects_quantities_below_the_service_minimum(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();

        $service = Service::factory()->create([
            'min_quantity' => 2,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1],
            ],
        ]));

        $response->assertSessionHasErrors(['items.0.quantity']);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    /**
     * Ensure inactive services cannot be ordered.
     */
    public function test_order_creation_rejects_inactive_services(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();
        $service = Service::factory()->inactive()->create();

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1],
            ],
        ]));

        $response->assertSessionHasErrors(['items.0.service_id']);
        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * Ensure payments above the grand total are rejected.
     */
    public function test_order_creation_rejects_payments_above_the_grand_total(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();

        $service = Service::factory()->create([
            'price' => 7000,
            'min_quantity' => 1,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'quantity' => 2],
            ],
            'paid_amount' => 99999,
        ]));

        $response->assertSessionHasErrors(['paid_amount']);
        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * Ensure fixed discounts above the subtotal are rejected.
     */
    public function test_order_creation_rejects_fixed_discounts_above_the_subtotal(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();

        $service = Service::factory()->create([
            'price' => 7000,
            'min_quantity' => 1,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1],
            ],
            'discount_type' => DiscountType::Fixed->value,
            'discount_value' => 8000,
        ]));

        $response->assertSessionHasErrors(['discount_value']);
        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * Ensure a new customer requires a name and percent discounts stay within 0–100.
     */
    public function test_order_creation_rejects_missing_new_customer_name_and_percent_discount_over_100(): void
    {
        $admin = User::factory()->admin()->create();
        $service = Service::factory()->create([
            'min_quantity' => 1,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_mode' => 'new',
            'customer_name' => '',
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1],
            ],
            'discount_type' => DiscountType::Percent->value,
            'discount_value' => 101,
        ]));

        $response->assertSessionHasErrors(['customer_name', 'discount_value']);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('customers', 0);
    }

    /**
     * Ensure at least one service item is required.
     */
    public function test_order_creation_requires_at_least_one_item(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [],
        ]));

        $response->assertSessionHasErrors(['items']);
        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * Ensure fractional quantities are rejected for countable (pcs/set) services.
     */
    public function test_order_creation_rejects_fractional_quantities_for_pcs_services(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = Customer::factory()->create();

        $service = Service::factory()->create([
            'unit' => ServiceUnit::Pcs,
            'price' => 15000,
            'min_quantity' => 1,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.store'), $this->orderPayload([
            'customer_id' => $customer->id,
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1.5],
            ],
        ]));

        $response->assertSessionHasErrors(['items.0.quantity']);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    /**
     * Build a default order payload for creation tests.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function orderPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_mode' => 'existing',
            'customer_id' => null,
            'customer_name' => '',
            'customer_phone' => '',
            'customer_address' => '',
            'customer_notes' => '',
            'items' => [],
            'discount_type' => DiscountType::Fixed->value,
            'discount_value' => 0,
            'delivery_fee' => 0,
            'paid_amount' => 0,
            'notes' => '',
            'estimated_completed_at' => '',
        ], $overrides);
    }
}
