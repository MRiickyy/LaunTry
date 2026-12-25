<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfirmationDialogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure admin pages render the shared confirmation dialog.
     */
    public function test_admin_layout_renders_the_confirmation_dialog(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('data-confirm-dialog', false);
        $response->assertSee('aria-labelledby="confirm-dialog-title"', false);
        $response->assertSee('aria-describedby="confirm-dialog-message"', false);
        $response->assertSee('data-confirm-cancel', false);
        $response->assertSee('data-confirm-accept', false);
        $response->assertSee('Batal');
    }

    /**
     * Ensure service deletion and status toggles ask for confirmation in the dialog.
     */
    public function test_service_actions_use_the_confirmation_dialog(): void
    {
        $admin = User::factory()->admin()->create();

        Service::factory()->create([
            'name' => 'Cuci Kering Setrika Reguler',
            'code' => 'CKS-REG',
            'category' => ServiceCategory::Kiloan,
            'unit' => ServiceUnit::Kg,
            'price' => 7000,
            'is_active' => true,
        ]);

        Service::factory()->inactive()->create([
            'name' => 'Bed Cover Lama',
            'code' => 'BC-LAMA',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.services.index'));

        $response->assertOk();
        $response->assertSee('data-confirm-title="Hapus layanan?"', false);
        $response->assertSee('Layanan Cuci Kering Setrika Reguler akan dihapus permanen dan tidak bisa dikembalikan.', false);
        $response->assertSee('data-confirm-action="Hapus layanan"', false);
        $response->assertSee('data-confirm-title="Nonaktifkan layanan?"', false);
        $response->assertSee('Layanan Cuci Kering Setrika Reguler tidak akan tampil sebagai pilihan saat membuat pesanan baru.', false);
        $response->assertSee('data-confirm-action="Nonaktifkan"', false);
        $response->assertSee('data-confirm-title="Aktifkan layanan?"', false);
        $response->assertSee('Layanan Bed Cover Lama akan tampil kembali sebagai pilihan saat membuat pesanan baru.', false);
        $response->assertSee('data-confirm-action="Aktifkan"', false);
        $response->assertDontSee('onsubmit=', false);
        $response->assertDontSee('return confirm(', false);
    }

    /**
     * Ensure the order "Opsi" panel opens as a popup dialog instead of an inline dropdown.
     */
    public function test_order_options_are_shown_in_a_popup_dialog(): void
    {
        $admin = User::factory()->admin()->create();

        Order::factory()->create([
            'order_number' => 'LDY-20261225-302',
            'status' => OrderStatus::Received,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('data-options-trigger', false);
        $response->assertSee('aria-haspopup="dialog"', false);
        $response->assertSee('data-options-dialog', false);
        $response->assertSee('aria-label="Opsi pesanan LDY-20261225-302"', false);
        $response->assertSee('data-options-close', false);
        $response->assertSee('Status saat ini');
        $response->assertDontSee('<details', false);
        $response->assertDontSee('data-open-on-load', false);
    }

    /**
     * Ensure order option dialogs reopen automatically after a validation error.
     */
    public function test_order_options_dialog_reopens_after_a_validation_error(): void
    {
        $admin = User::factory()->admin()->create();

        $order = Order::factory()->create([
            'order_number' => 'LDY-20261225-303',
            'status' => OrderStatus::Ironing,
        ]);

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Cancelled->value,
                'cancellation_reason' => '',
                'order_id' => $order->id,
            ]);

        $response->assertOk();
        $response->assertSee('Alasan pembatalan wajib diisi.');
        $response->assertSee('data-open-on-load', false);
    }

    /**
     * Ensure order status options and cancellation ask for confirmation in the dialog.
     */
    public function test_order_option_actions_use_the_confirmation_dialog(): void
    {
        $admin = User::factory()->admin()->create();

        Order::factory()->create([
            'order_number' => 'LDY-20261225-301',
            'status' => OrderStatus::Washing,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('data-confirm-title="Ubah status pesanan?"', false);
        $response->assertSee('Status pesanan LDY-20261225-301 akan diubah dari Dicuci menjadi Disetrika.', false);
        $response->assertSee('data-confirm-action="Ubah ke Disetrika"', false);
        $response->assertSee('data-confirm-title="Batalkan pesanan?"', false);
        $response->assertSee('Pesanan LDY-20261225-301 akan dibatalkan. Status yang sudah dibatalkan tidak bisa diubah lagi.', false);
        $response->assertSee('data-confirm-action="Batalkan pesanan"', false);
        $response->assertDontSee('onsubmit=', false);
        $response->assertDontSee('return confirm(', false);
    }
}
