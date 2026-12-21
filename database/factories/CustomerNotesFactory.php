<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\CustomerNotes;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerNotes>
 */
class CustomerNotesFactory extends Factory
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
            'type' => fake()->randomElement(['call', 'quote', 'visit', 'interaction']),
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
}
