<?php

namespace Database\Factories;

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('SRV-###??')),
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(ServiceCategory::cases()),
            'unit' => fake()->randomElement(ServiceUnit::cases()),
            'price' => fake()->numberBetween(5, 50) * 1000,
            'estimated_hours' => fake()->randomElement([12, 24, 48, 72]),
            'min_quantity' => fake()->randomElement([1, 2, 3]),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    /**
     * Set a specific category on the service.
     */
    public function category(ServiceCategory $category): static
    {
        return $this->state(fn (array $attributes): array => [
            'category' => $category,
        ]);
    }
}
