<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerNote>
 */
class CustomerNoteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => fn (): int => Tenant::query()->firstOrFail()->getKey(),
            'customer_id' => Customer::factory(),
            'user_id' => null,
            'service_order_id' => null,
            'type' => fake()->randomElement(['call', 'quote', 'visit', 'interaction', 'note']),
            'content' => fake()->paragraph(),
        ];
    }

    public function call(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'call',
        ]);
    }

    public function quote(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'quote',
        ]);
    }

    public function visit(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'visit',
        ]);
    }

    public function interaction(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'interaction',
        ]);
    }

    public function forServiceOrder(int $serviceOrderId): static
    {
        return $this->state(fn (array $attributes): array => [
            'service_order_id' => $serviceOrderId,
            'type' => $attributes['type'] ?? 'note',
        ]);
    }
}
