<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Tenant;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $make = fake()->randomElement(['Nissan', 'Toyota', 'Volkswagen', 'Kia', 'Mazda', 'Chevrolet']);
        $models = [
            'Nissan' => ['Versa', 'Sentra', 'X-Trail'],
            'Toyota' => ['Corolla', 'Yaris', 'RAV4'],
            'Volkswagen' => ['Jetta', 'Vento', 'Taos'],
            'Kia' => ['Rio', 'Forte', 'Sportage'],
            'Mazda' => ['Mazda 3', 'CX-30', 'Mazda 2'],
            'Chevrolet' => ['Aveo', 'Onix', 'Tracker'],
        ];

        return [
            'tenant_id' => fn (): int => Tenant::query()->firstOrFail()->getKey(),
            'customer_id' => Customer::factory(),
            'make' => $make,
            'model' => fake()->randomElement($models[$make]),
            'version' => fake()->optional()->randomElement(['Base', 'Comfortline', 'Advance', 'Sport']),
            'year' => fake()->numberBetween(2012, (int) date('Y')),
            'color' => fake()->safeColorName(),
            'license_plate' => strtoupper(fake()->bothify('???-###')),
            'vin' => strtoupper(fake()->bothify('?#?###########??##')),
            'fuel_type' => fake()->randomElement(['Gasolina', 'Diésel', 'Híbrido']),
            'transmission' => fake()->randomElement(['Manual', 'Automática', 'CVT']),
            'hologram' => fake()->randomElement(['exempt', '00', '0', '1', '2', null]),
            'notes' => fake()->optional()->sentence(),
            'is_active' => fake()->boolean(90),
        ];
    }
}
