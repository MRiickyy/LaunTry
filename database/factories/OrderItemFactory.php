<?php

namespace Database\Factories;

use App\Enums\ServiceUnit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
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

        return [
            'order_id' => Order::factory(),
            'service_id' => Service::factory(),
            'service_name' => fake()->words(3, true),
            'unit' => ServiceUnit::Kg->value,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => (int) round($unitPrice * $quantity),
        ];
    }

    /**
     * Build the item from an existing service and snapshot its details.
     */
    public function forService(Service $service): static
    {
        return $this->state(fn (array $attributes): array => [
            'service_id' => $service->id,
            'service_name' => $service->name,
            'unit' => $service->unit->value,
            'unit_price' => $service->price,
            'subtotal' => (int) round($service->price * (float) $attributes['quantity']),
        ]);
    }
}
