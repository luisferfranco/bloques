<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => fn (): int => Tenant::query()->firstOrFail()->getKey(),
            'type' => 'individual',
            'name' => fake()->name(),
            'company_name' => null,
            'trade_name' => null,
            'tax_id' => null,
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'address' => [
                'street' => fake()->streetAddress(),
                'city' => fake()->city(),
                'postal_code' => fake()->postcode(),
            ],
            'notes' => fake()->sentence(),
            'preferred_contact' => null,
            'marketing_consent_at' => fake()->boolean(60)
                ? Carbon::instance(fake()->dateTimeBetween('-1 year', 'now'))
                : null,
            'is_active' => fake()->boolean(85),
        ];
    }

    public function individual(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'individual',
            'name' => $attributes['name'] ?? fake()->name(),
            'company_name' => null,
            'trade_name' => null,
            'tax_id' => null,
            'preferred_contact' => null,
        ]);
    }

    public function company(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'company',
            'name' => null,
            'company_name' => fake()->company(),
            'trade_name' => fake()->companySuffix() === 'Inc' ? fake()->company() : fake()->words(2, true),
            'tax_id' => fake()->numerify('###-###-###'),
            'birth_date' => null,
            'preferred_contact' => fake()->name(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
