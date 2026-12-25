<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure guests cannot update an order status.
     */
    public function test_guest_cannot_update_order_status(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Received]);

        $response = $this->patch(route('admin.orders.update-status', $order), [
            'status' => OrderStatus::Washing->value,
        ]);

        $response->assertRedirect(route('admin.login'));
        $this->assertSame(OrderStatus::Received, $order->refresh()->status);
    }

    /**
     * Ensure staff accounts cannot update an order status.
     */
    public function test_staff_user_cannot_update_order_status(): void
    {
        $staff = User::factory()->create();
        $order = Order::factory()->create(['status' => OrderStatus::Received]);

        $response = $this->actingAs($staff)->patch(route('admin.orders.update-status', $order), [
            'status' => OrderStatus::Washing->value,
        ]);

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->assertSame(OrderStatus::Received, $order->refresh()->status);
    }

    /**
     * Ensure an admin can advance an order status with a single action.
     */
    public function test_admin_can_advance_order_status_with_one_tap(): void
    {
        $admin = User::factory()->admin()->create();

        $order = Order::factory()->create([
            'status' => OrderStatus::Received,
            'completed_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Washing->value,
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('status', "Status pesanan {$order->order_number} diubah menjadi Dicuci.");

        $order->refresh();

        $this->assertSame(OrderStatus::Washing, $order->status);
        $this->assertNull($order->completed_at);
        $this->assertNull($order->cancelled_at);
        $this->assertNull($order->cancellation_reason);
    }

    /**
     * Ensure an admin can skip forward to a later workflow stage.
     */
    public function test_admin_can_skip_forward_to_a_later_stage(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::Received]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Ready->value,
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('status');

        $this->assertSame(OrderStatus::Ready, $order->refresh()->status);
    }

    /**
     * Ensure an admin cannot move an order status backwards.
     */
    public function test_admin_cannot_move_status_backwards(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::Ready]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Washing->value,
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('error', 'Status pesanan tidak dapat diubah dari Siap Diambil ke Dicuci.');

        $this->assertSame(OrderStatus::Ready, $order->refresh()->status);
    }

    /**
     * Ensure completed and cancelled orders cannot change status again.
     */
    public function test_terminal_orders_cannot_change_status(): void
    {
        $admin = User::factory()->admin()->create();

        $completed = Order::factory()->create([
            'status' => OrderStatus::Completed,
            'completed_at' => now(),
        ]);

        $cancelled = Order::factory()->cancelled('Pelanggan pindah kota.')->create();

        $completedResponse = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $completed), [
                'status' => OrderStatus::Washing->value,
            ]);

        $completedResponse->assertRedirect(route('admin.orders.index'));
        $completedResponse->assertSessionHas('error', 'Status pesanan tidak dapat diubah dari Selesai ke Dicuci.');
        $this->assertSame(OrderStatus::Completed, $completed->refresh()->status);

        $cancelledResponse = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $cancelled), [
                'status' => OrderStatus::Washing->value,
            ]);

        $cancelledResponse->assertRedirect(route('admin.orders.index'));
        $cancelledResponse->assertSessionHas('error', 'Status pesanan tidak dapat diubah dari Dibatalkan ke Dicuci.');
        $this->assertSame(OrderStatus::Cancelled, $cancelled->refresh()->status);
    }

    /**
     * Ensure completing an order records the completion time.
     */
    public function test_admin_can_complete_an_order(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create([
            'status' => OrderStatus::Ready,
            'completed_at' => null,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Completed->value,
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('status', "Status pesanan {$order->order_number} diubah menjadi Selesai.");

        $order->refresh();

        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertNotNull($order->completed_at);
        $this->assertNull($order->cancelled_at);
        $this->assertNull($order->cancellation_reason);
    }

    /**
     * Ensure cancelling an order requires a meaningful reason.
     */
    public function test_cancelling_an_order_requires_a_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create([
            'status' => OrderStatus::Ironing,
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ]);

        $missingReason = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Cancelled->value,
            ]);

        $missingReason->assertRedirect(route('admin.orders.index'));
        $missingReason->assertSessionHasErrors(['cancellation_reason' => 'Alasan pembatalan wajib diisi.']);
        $this->assertSame(OrderStatus::Ironing, $order->refresh()->status);
        $this->assertNull($order->cancellation_reason);

        $blankReason = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Cancelled->value,
                'cancellation_reason' => '   ',
            ]);

        $blankReason->assertSessionHasErrors(['cancellation_reason' => 'Alasan pembatalan wajib diisi.']);
        $this->assertSame(OrderStatus::Ironing, $order->refresh()->status);

        $shortReason = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Cancelled->value,
                'cancellation_reason' => 'no',
            ]);

        $shortReason->assertSessionHasErrors(['cancellation_reason' => 'Alasan pembatalan minimal 3 karakter.']);
        $this->assertSame(OrderStatus::Ironing, $order->refresh()->status);
    }

    /**
     * Ensure validation errors for cancellation are shown on the order list.
     */
    public function test_cancellation_validation_error_is_shown_on_the_order_list(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create([
            'order_number' => 'LDY-20261225-101',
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
        $response->assertSee('LDY-20261225-101');
        $response->assertSee('data-open-on-load', false);
        $this->assertSame(OrderStatus::Ironing, $order->refresh()->status);
    }

    /**
     * Ensure an admin can cancel an order with a stored reason.
     */
    public function test_admin_can_cancel_an_order_with_a_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create([
            'status' => OrderStatus::Ironing,
            'completed_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Cancelled->value,
                'cancellation_reason' => '  Pelanggan membatalkan karena pindah kota.  ',
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHas('status', "Pesanan {$order->order_number} telah dibatalkan.");

        $order->refresh();

        $this->assertSame(OrderStatus::Cancelled, $order->status);
        $this->assertSame('Pelanggan membatalkan karena pindah kota.', $order->cancellation_reason);
        $this->assertNotNull($order->cancelled_at);
        $this->assertNull($order->completed_at);
    }

    /**
     * Ensure unknown status values are rejected.
     */
    public function test_unknown_status_value_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::Received]);

        $response = $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => 'shipping',
            ]);

        $response->assertRedirect(route('admin.orders.index'));
        $response->assertSessionHasErrors(['status' => 'Status pesanan tidak valid.']);
        $this->assertSame(OrderStatus::Received, $order->refresh()->status);
    }

    /**
     * Ensure status changes are immediately reflected on the dashboard.
     */
    public function test_dashboard_reflects_order_status_changes(): void
    {
        $admin = User::factory()->admin()->create();

        $order = Order::factory()->create([
            'status' => OrderStatus::Ironing,
            'subtotal' => 50000,
            'total_price' => 50000,
            'received_at' => now(),
            'estimated_completed_at' => now()->addHour(),
        ]);

        $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Ready->value,
            ])
            ->assertRedirect(route('admin.orders.index'));

        $readyDashboard = $this->actingAs($admin)->get(route('admin.dashboard'));

        $readyDashboard->assertOk();
        $readyDashboard->assertViewHas('summary', fn (array $summary): bool => $summary['in_progress'] === 0 && $summary['ready'] === 1);
        $readyDashboard->assertSee('Siap Diambil');

        $this->actingAs($admin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.update-status', $order), [
                'status' => OrderStatus::Cancelled->value,
                'cancellation_reason' => 'Pelanggan berubah pikiran.',
            ])
            ->assertRedirect(route('admin.orders.index'));

        $cancelledDashboard = $this->actingAs($admin)->get(route('admin.dashboard'));

        $cancelledDashboard->assertOk();
        $cancelledDashboard->assertViewHas('summary', fn (array $summary): bool => $summary['ready'] === 0 && $summary['in_progress'] === 0 && $summary['cancelled'] === 1);
        $cancelledDashboard->assertViewHas('totalRevenue', 0);
        $cancelledDashboard->assertSee('Dibatalkan');
    }

    /**
     * Ensure the order list renders one-tap actions, other status options, and cancellation details.
     */
    public function test_order_list_shows_status_actions_and_cancellation_reason(): void
    {
        $admin = User::factory()->admin()->create();

        $activeOrder = Order::factory()->create([
            'order_number' => 'LDY-20261225-201',
            'status' => OrderStatus::Received,
        ]);

        Order::factory()->cancelled('Salah input ukuran.')->create([
            'order_number' => 'LDY-20261225-202',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertSee('Mulai Cuci');
        $response->assertSee('Ubah ke Siap Diambil');
        $response->assertSee('Batalkan pesanan');
        $response->assertSee('Salah input ukuran.');
        $response->assertSee(route('admin.orders.update-status', $activeOrder), false);
    }

    /**
     * Ensure terminal orders do not render further status actions.
     */
    public function test_terminal_orders_do_not_show_status_actions(): void
    {
        $admin = User::factory()->admin()->create();

        Order::factory()->cancelled('Pelanggan tidak jadi.')->create();

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertOk();
        $response->assertDontSee('Mulai Cuci');
        $response->assertDontSee('Batalkan pesanan');
        $response->assertDontSee('Ubah ke');
    }
}
