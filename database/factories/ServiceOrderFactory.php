<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<ServiceOrder>
 */
class ServiceOrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $openedAt = Carbon::instance(fake()->dateTimeBetween('-2 months', '-3 days'));
        $status = fake()->randomElement([
            ServiceOrder::STATUS_RECEIVED,
            ServiceOrder::STATUS_DIAGNOSING,
            ServiceOrder::STATUS_AWAITING_APPROVAL,
            ServiceOrder::STATUS_APPROVED,
            ServiceOrder::STATUS_IN_PROGRESS,
            ServiceOrder::STATUS_ON_HOLD,
            ServiceOrder::STATUS_COMPLETED,
            ServiceOrder::STATUS_DELIVERED,
            ServiceOrder::STATUS_CANCELLED,
        ]);

        $promisedAt = fake()->boolean(85) ? $openedAt->copy()->addDays(fake()->numberBetween(1, 7)) : null;
        $completedAt = in_array($status, [ServiceOrder::STATUS_COMPLETED, ServiceOrder::STATUS_DELIVERED], true)
            ? ($promisedAt?->copy()->addHours(fake()->numberBetween(1, 48)) ?? $openedAt->copy()->addDays(fake()->numberBetween(1, 5)))
            : null;
        $deliveredAt = $status === ServiceOrder::STATUS_DELIVERED
            ? $completedAt?->copy()->addHours(fake()->numberBetween(1, 24))
            : null;

        return [
            'tenant_id' => fn (): int => Tenant::query()->firstOrFail()->getKey(),
            'customer_id' => function (array $attributes): int {
                return Customer::factory()->create([
                    'tenant_id' => $attributes['tenant_id'],
                ])->getKey();
            },
            'vehicle_id' => function (array $attributes): int {
                return Vehicle::factory()->create([
                    'tenant_id' => $attributes['tenant_id'],
                    'customer_id' => $attributes['customer_id'],
                ])->getKey();
            },
            'order_number' => 'TEMP-'.fake()->unique()->numerify('######'),
            'status' => $status,
            'opened_by' => fn (array $attributes): ?int => User::query()->first()?->getKey(),
            'assigned_to' => fn (array $attributes): ?int => User::query()->inRandomOrder()->value('id'),
            'opened_at' => $openedAt,
            'promised_at' => $promisedAt,
            'completed_at' => $completedAt,
            'delivered_at' => $deliveredAt,
            'odometer' => fake()->optional()->numberBetween(10000, 250000),
            'fuel_level' => fake()->optional()->randomElement(['empty', 'quarter', 'half', 'three_quarters', 'full']),
            'customer_complaint' => fake()->sentence(10),
            'diagnosis' => fake()->optional()->paragraph(),
            'work_performed' => in_array($status, [ServiceOrder::STATUS_COMPLETED, ServiceOrder::STATUS_DELIVERED], true)
                ? fake()->paragraph()
                : fake()->optional()->paragraph(),
            'internal_notes' => fake()->optional()->sentence(),
            'subtotal' => 0,
            'discount' => 0,
            'tax' => 0,
            'total' => 0,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (ServiceOrder $serviceOrder): void {
            if ($serviceOrder->order_number === null || str_starts_with($serviceOrder->order_number, 'TEMP-')) {
                $serviceOrder->forceFill([
                    'order_number' => ServiceOrder::generateOrderNumber($serviceOrder->getKey()),
                ])->saveQuietly();
            }
        });
    }

    public function forVehicle(Vehicle $vehicle): static
    {
        return $this->state(fn (array $attributes): array => [
            'tenant_id' => $vehicle->tenant_id,
            'customer_id' => $vehicle->customer_id,
            'vehicle_id' => $vehicle->getKey(),
        ]);
    }

    public function status(string $status): static
    {
        return $this->state(function (array $attributes) use ($status): array {
            $openedAt = Carbon::parse($attributes['opened_at'] ?? now()->subDays(3));
            $promisedAt = Carbon::parse($attributes['promised_at'] ?? $openedAt->copy()->addDay());
            $completedAt = $promisedAt->copy()->addHours(4);
            $deliveredAt = $completedAt->copy()->addHours(2);

            return match ($status) {
                ServiceOrder::STATUS_RECEIVED, ServiceOrder::STATUS_DIAGNOSING, ServiceOrder::STATUS_AWAITING_APPROVAL, ServiceOrder::STATUS_APPROVED, ServiceOrder::STATUS_IN_PROGRESS, ServiceOrder::STATUS_ON_HOLD, ServiceOrder::STATUS_CANCELLED => [
                    'status' => $status,
                    'opened_at' => $openedAt,
                    'promised_at' => $promisedAt,
                    'completed_at' => null,
                    'delivered_at' => null,
                ],
                ServiceOrder::STATUS_COMPLETED => [
                    'status' => $status,
                    'opened_at' => $openedAt,
                    'promised_at' => $promisedAt,
                    'completed_at' => $completedAt,
                    'delivered_at' => null,
                ],
                ServiceOrder::STATUS_DELIVERED => [
                    'status' => $status,
                    'opened_at' => $openedAt,
                    'promised_at' => $promisedAt,
                    'completed_at' => $completedAt,
                    'delivered_at' => $deliveredAt,
                ],
                default => ['status' => $status],
            };
        });
    }
}
