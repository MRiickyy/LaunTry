<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->randomFloat(1, 1, 8);
        $unitPrice = fake()->numberBetween(4, 50) * 1000;
        $subtotal = (int) round($unitPrice * $quantity);
        $receivedAt = Carbon::instance(fake()->dateTimeBetween('-21 days', 'now'));
        $status = fake()->randomElement(OrderStatus::cases());
        $paymentStatus = fake()->randomElement(PaymentStatus::cases());

        return [
            'order_number' => 'LT-'.fake()->unique()->numerify('########'),
            'customer_id' => Customer::factory(),
            'subtotal' => $subtotal,
            'discount_type' => null,
            'discount_value' => 0,
            'discount_amount' => 0,
            'delivery_fee' => 0,
            'total_price' => $subtotal,
            'paid_amount' => match ($paymentStatus) {
                PaymentStatus::Paid => $subtotal,
                PaymentStatus::PartiallyPaid => (int) round($subtotal / 2),
                PaymentStatus::Unpaid => 0,
            },
            'status' => $status,
            'payment_status' => $paymentStatus,
            'notes' => fake()->optional(0.25)->sentence(),
            'received_at' => $receivedAt,
            'estimated_completed_at' => $receivedAt->copy()->addHours(48),
            'completed_at' => $status === OrderStatus::Completed
                ? $receivedAt->copy()->addHours(48)
                : null,
            'cancelled_at' => $status === OrderStatus::Cancelled
                ? $receivedAt->copy()->addHours(24)
                : null,
            'cancellation_reason' => $status === OrderStatus::Cancelled
                ? 'Pelanggan membatalkan pesanan.'
                : null,
            'created_by' => null,
        ];
    }

    /**
     * Set a specific workflow status on the order.
     */
    public function status(OrderStatus $status): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => $status,
        ]);
    }

    /**
     * Indicate that the order has been cancelled with a reason.
     */
    public function cancelled(string $reason = 'Pelanggan membatalkan pesanan.'): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => OrderStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
            'completed_at' => null,
        ]);
    }

    /**
     * Indicate that the order has been paid in full.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => PaymentStatus::Paid,
            'paid_amount' => $attributes['total_price'],
        ]);
    }

    /**
     * Indicate that the order has been partially paid.
     */
    public function partiallyPaid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => PaymentStatus::PartiallyPaid,
            'paid_amount' => (int) round($attributes['total_price'] / 2),
        ]);
    }

    /**
     * Indicate that the order has not been paid yet.
     */
    public function unpaid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => PaymentStatus::Unpaid,
            'paid_amount' => 0,
        ]);
    }
}
