<?php

namespace Database\Factories;

use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceOrderItem>
 */
class ServiceOrderItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->randomFloat(2, 1, 5);
        $unitPrice = fake()->numberBetween(15000, 250000); // cents
        $discount = fake()->boolean(25) ? fake()->numberBetween(1000, 20000) : 0;
        $taxRate = fake()->randomElement([0, 8, 16]);
        $lineSubtotal = (int) round($quantity * $unitPrice);
        $lineBase = max($lineSubtotal - $discount, 0);
        $tax = (int) round($lineBase * ($taxRate / 100));

        return [
            'service_order_id' => ServiceOrder::factory(),
            'type' => fake()->randomElement(['labor', 'part', 'service', 'other']),
            'description' => fake()->randomElement([
                'Cambio de aceite de motor',
                'Filtro de aceite',
                'Revisión de frenos delanteros',
                'Alineación y balanceo',
                'Diagnóstico computarizado',
                'Bujías',
                'Mano de obra general',
            ]),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount' => $discount,
            'tax_rate' => $taxRate,
            'total' => $lineBase + $tax,
        ];
    }
}
