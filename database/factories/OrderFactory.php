<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Service;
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
        $receivedAt = Carbon::instance(fake()->dateTimeBetween('-21 days', 'now'));
        $status = fake()->randomElement(OrderStatus::cases());

        return [
            'order_number' => 'LT-'.fake()->unique()->numerify('########'),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->numerify('08##########'),
            'service_id' => Service::factory(),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => (int) round($unitPrice * $quantity),
            'status' => $status,
            'payment_status' => fake()->randomElement(PaymentStatus::cases()),
            'notes' => fake()->optional(0.25)->sentence(),
            'received_at' => $receivedAt,
            'estimated_completed_at' => $receivedAt->copy()->addHours(48),
            'completed_at' => $status === OrderStatus::Completed
                ? $receivedAt->copy()->addHours(48)
                : null,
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
     * Indicate that the order has been paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => PaymentStatus::Paid,
        ]);
    }

    /**
     * Indicate that the order has not been paid yet.
     */
    public function unpaid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'payment_status' => PaymentStatus::Unpaid,
        ]);
    }
}
