<?php

namespace Tests\Feature\Admin;

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure guests cannot access any service management page.
     */
    public function test_guest_is_redirected_to_login_when_accessing_services(): void
    {
        $this->get(route('admin.services.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.services.create'))->assertRedirect(route('admin.login'));
    }

    /**
     * Ensure an admin can view the service list with its summary.
     */
    public function test_admin_can_view_services_index(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'code' => 'CKS-REG',
            'category' => ServiceCategory::Kiloan,
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.services.index'));

        $response->assertOk();
        $response->assertSee('Master Layanan');
        $response->assertSee($service->name);
        $response->assertSee($service->code);
        $response->assertSee('Rp 7.000');
        $response->assertViewHas('summary', fn (array $summary): bool => $summary === [
            'total' => 1,
            'active' => 1,
            'inactive' => 0,
        ]);
    }

    /**
     * Ensure the service list can be filtered by keyword, category, and status.
     */
    public function test_services_index_can_be_filtered(): void
    {
        $admin = User::factory()->admin()->create();

        $matching = Service::factory()->category(ServiceCategory::Satuan)->create([
            'name' => 'Cuci Bed Cover',
            'is_active' => true,
        ]);

        $otherCategory = Service::factory()->category(ServiceCategory::Kiloan)->create([
            'name' => 'Cuci Kering Lipat',
            'is_active' => true,
        ]);

        $inactive = Service::factory()->inactive()->category(ServiceCategory::Satuan)->create([
            'name' => 'Bed Cover Lama',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.services.index', [
            'search' => 'Bed Cover',
            'category' => ServiceCategory::Satuan->value,
            'status' => 'active',
        ]));

        $response->assertOk();
        $response->assertSee($matching->name);
        $response->assertDontSee($otherCategory->name);
        $response->assertDontSee($inactive->name);
    }

    /**
     * Ensure the create form renders with category and unit options.
     */
    public function test_admin_can_view_create_service_form(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.services.create'));

        $response->assertOk();
        $response->assertSee('Tambah Layanan');
        $response->assertSee('Cuci Kiloan');
        $response->assertSee('Kilogram (kg)');
    }

    /**
     * Ensure an admin can store a new service with a normalized code.
     */
    public function test_admin_can_store_service(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.services.store'), $this->servicePayload([
            'code' => 'cks-new',
        ]));

        $response->assertRedirect(route('admin.services.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('services', [
            'code' => 'CKS-NEW',
            'name' => 'Cuci Kering Setrika Baru',
            'category' => ServiceCategory::Kiloan->value,
            'unit' => ServiceUnit::Kg->value,
            'price' => 8000,
            'is_active' => true,
        ]);
    }

    /**
     * Ensure required fields are validated when storing a service.
     */
    public function test_store_service_validates_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.services.create'))
            ->post(route('admin.services.store'), []);

        $response->assertRedirect(route('admin.services.create'));
        $response->assertSessionHasErrors([
            'code',
            'name',
            'category',
            'unit',
            'price',
            'estimated_hours',
            'min_quantity',
        ]);
    }

    /**
     * Ensure duplicate service codes are rejected.
     */
    public function test_store_service_rejects_duplicate_code(): void
    {
        $admin = User::factory()->admin()->create();

        Service::factory()->create(['code' => 'CKS-REG']);

        $response = $this->actingAs($admin)
            ->from(route('admin.services.create'))
            ->post(route('admin.services.store'), $this->servicePayload([
                'code' => 'cks-reg',
            ]));

        $response->assertRedirect(route('admin.services.create'));
        $response->assertSessionHasErrors('code');
    }

    /**
     * Ensure an admin can update an existing service.
     */
    public function test_admin_can_update_service(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create([
            'code' => 'CKS-REG',
            'name' => 'Cuci Kering Setrika Reguler',
            'price' => 7000,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.services.update', $service), $this->servicePayload([
            'code' => 'CKS-REG',
            'name' => 'Cuci Kering Setrika Premium',
            'price' => 9000,
        ]));

        $response->assertRedirect(route('admin.services.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Cuci Kering Setrika Premium',
            'price' => 9000,
        ]);
    }

    /**
     * Ensure the edit form renders the existing service data.
     */
    public function test_admin_can_view_edit_service_form(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create([
            'name' => 'Setrika Uap Kiloan',
            'code' => 'STR-KG',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.services.edit', $service));

        $response->assertOk();
        $response->assertSee('Edit Layanan');
        $response->assertSee($service->name);
        $response->assertSee($service->code);
    }

    /**
     * Ensure an admin can toggle a service between active and inactive.
     */
    public function test_admin_can_toggle_service_status(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->patch(route('admin.services.toggle-status', $service));

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertFalse($service->refresh()->is_active);
    }

    /**
     * Ensure an unused service can be deleted.
     */
    public function test_admin_can_delete_unused_service(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.services.destroy', $service));

        $response->assertRedirect(route('admin.services.index'));
        $response->assertSessionHas('status');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    /**
     * Ensure a service that is referenced by an order cannot be deleted.
     */
    public function test_service_used_by_order_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();

        $service = Service::factory()->create();

        $order = Order::factory()->create();

        $order->items()->create([
            'service_id' => $service->id,
            'service_name' => $service->name,
            'unit' => $service->unit->value,
            'quantity' => 1,
            'unit_price' => $service->price,
            'subtotal' => $service->price,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.services.destroy', $service));

        $response->assertRedirect(route('admin.services.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('services', ['id' => $service->id]);
    }

    /**
     * Build a valid service payload.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function servicePayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'CKS-NEW',
            'name' => 'Cuci Kering Setrika Baru',
            'category' => ServiceCategory::Kiloan->value,
            'unit' => ServiceUnit::Kg->value,
            'price' => 8000,
            'estimated_hours' => 24,
            'min_quantity' => 2,
            'description' => 'Layanan uji coba.',
            'is_active' => '1',
        ], $overrides);
    }
}
