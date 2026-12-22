<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class ServiceOrderSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::query()->where('slug', 'default-tenant')->first() ?? Tenant::query()->first();

        if (! $tenant) {
            $this->command?->warn('No tenant found. Skipping ServiceOrderSeeder.');

            return;
        }

        $users = $tenant->users()->get();
        if ($users->isEmpty()) {
            $users = User::query()->take(2)->get();
            foreach ($users as $user) {
                $tenant->users()->syncWithoutDetaching([$user->id => ['is_owner' => false]]);
            }
        }

        $customers = Customer::query()
            ->where('tenant_id', $tenant->id)
            ->with(['vehicles' => fn ($query) => $query->where('tenant_id', $tenant->id)])
            ->get();

        if ($customers->isEmpty()) {
            $this->command?->warn('No customers found. Run CrmSeeder first.');

            return;
        }

        $statuses = [
            ServiceOrder::STATUS_RECEIVED,
            ServiceOrder::STATUS_DIAGNOSING,
            ServiceOrder::STATUS_AWAITING_APPROVAL,
            ServiceOrder::STATUS_APPROVED,
            ServiceOrder::STATUS_IN_PROGRESS,
            ServiceOrder::STATUS_ON_HOLD,
            ServiceOrder::STATUS_COMPLETED,
            ServiceOrder::STATUS_DELIVERED,
            ServiceOrder::STATUS_CANCELLED,
        ];

        foreach ($customers as $index => $customer) {
            $vehicle = $customer->vehicles->first();

            if (! $vehicle) {
                $vehicle = Vehicle::factory()->for($tenant)->for($customer)->create();
            }

            $status = $statuses[$index % count($statuses)];
            $openedAt = now()->subDays(10 - $index)->setTime(9, 0);
            $promisedAt = $openedAt->copy()->addDays(2);
            $completedAt = in_array($status, [ServiceOrder::STATUS_COMPLETED, ServiceOrder::STATUS_DELIVERED], true)
                ? $promisedAt->copy()->addHours(3)
                : null;
            $deliveredAt = $status === ServiceOrder::STATUS_DELIVERED
                ? $completedAt?->copy()->addHours(2)
                : null;

            $order = ServiceOrder::query()->create([
                'tenant_id' => $tenant->id,
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'order_number' => 'TEMP-'.str_pad((string) ($index + 1), 6, '0', STR_PAD_LEFT),
                'status' => $status,
                'opened_by' => $users->first()?->id,
                'assigned_to' => $users->isNotEmpty() ? $users->random()->id : null,
                'opened_at' => $openedAt,
                'promised_at' => $promisedAt,
                'completed_at' => $completedAt,
                'delivered_at' => $deliveredAt,
                'odometer' => fake()->numberBetween(20000, 180000),
                'fuel_level' => fake()->randomElement(['quarter', 'half', 'three_quarters', 'full']),
                'customer_complaint' => fake()->sentence(12),
                'diagnosis' => in_array($status, [ServiceOrder::STATUS_RECEIVED], true) ? null : fake()->sentence(14),
                'work_performed' => in_array($status, [ServiceOrder::STATUS_COMPLETED, ServiceOrder::STATUS_DELIVERED], true) ? fake()->sentence(16) : null,
                'internal_notes' => fake()->optional()->sentence(),
                'subtotal' => 0,
                'discount' => 0,
                'tax' => 0,
                'total' => 0,
            ]);

            $order->forceFill([
                'order_number' => ServiceOrder::generateOrderNumber($order->getKey()),
            ])->saveQuietly();

            $items = ServiceOrderItem::factory()
                ->count(fake()->numberBetween(1, 3))
                ->for($order)
                ->create();

            // Ensure totals match persisted items.
            $subtotal = 0;
            $discount = 0;
            $tax = 0;
            foreach ($items as $item) {
                $lineSubtotal = (int) round(((float) $item->quantity) * $item->unit_price);
                $lineDiscount = (int) $item->discount;
                $lineBase = max($lineSubtotal - $lineDiscount, 0);
                $lineTax = (int) round($lineBase * (((float) $item->tax_rate) / 100));
                $item->update(['total' => $lineBase + $lineTax]);
                $subtotal += $lineSubtotal;
                $discount += $lineDiscount;
                $tax += $lineTax;
            }

            $order->update([
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => max($subtotal - $discount + $tax, 0),
            ]);

            if ($users->isNotEmpty()) {
                $order->notes()->create([
                    'tenant_id' => $tenant->id,
                    'customer_id' => $customer->id,
                    'user_id' => $users->random()->id,
                    'type' => 'note',
                    'content' => 'Nota inicial de la orden de servicio.',
                ]);
            }
        }
    }
}
