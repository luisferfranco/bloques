<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\CustomerNotes;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class CrmSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::query()->where('slug', 'default-tenant')->first()
            ?? Tenant::query()->first();

        if (! $tenant) {
            $this->command?->warn('No tenant found. Skipping CrmSeeder.');

            return;
        }

        $users = $tenant->users()->get();

        if ($users->isEmpty()) {
            $users = User::query()->take(2)->get();

            foreach ($users as $user) {
                $tenant->users()->syncWithoutDetaching([$user->id => ['is_owner' => false]]);
            }
        }

        $customers = collect([
            [
                'name' => 'Mariana López',
                'type' => 'individual',
                'email' => 'mariana.lopez@example.com',
                'phone' => '555-101-2001',
                'marketing_consent_at' => now()->subDays(12),
                'notes' => 'Prefiere contacto por WhatsApp en horario vespertino.',
            ],
            [
                'name' => 'Carlos Rivera',
                'type' => 'individual',
                'email' => 'carlos.rivera@example.com',
                'phone' => '555-101-2002',
                'marketing_consent_at' => now()->subMonths(2),
                'notes' => 'Cliente recurrente de mantenimiento preventivo.',
            ],
            [
                'name' => null,
                'company_name' => 'Talleres del Norte S.A. de C.V.',
                'trade_name' => 'Talleres del Norte',
                'type' => 'company',
                'preferred_contact' => 'Ana Torres',
                'email' => 'contacto@talleresnorte.test',
                'phone' => '555-300-4000',
                'tax_id' => 'TNO010101AA1',
                'notes' => 'Cuenta corporativa con flotilla mediana.',
            ],
        ])->map(function (array $attributes) use ($tenant, $users): Customer {
            $customer = Customer::query()->updateOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'email' => $attributes['email'],
                ],
                [
                    ...$attributes,
                    'is_active' => true,
                    'address' => [
                        'street' => fake()->streetName(),
                        'city' => fake()->city(),
                        'state' => fake()->state(),
                        'postal_code' => fake()->postcode(),
                    ],
                ],
            );

            if ($customer->isCompany()) {
                CustomerContact::query()->updateOrCreate(
                    [
                        'customer_id' => $customer->id,
                        'email' => 'ana.torres@talleresnorte.test',
                    ],
                    [
                        'name' => 'Ana Torres',
                        'position' => 'Compras',
                        'phone' => '555-300-4001',
                        'is_primary' => true,
                        'notes' => 'Contacto principal para cotizaciones y facturación.',
                    ],
                );

                CustomerContact::query()->updateOrCreate(
                    [
                        'customer_id' => $customer->id,
                        'email' => 'luis.mora@talleresnorte.test',
                    ],
                    [
                        'name' => 'Luis Mora',
                        'position' => 'Operaciones',
                        'phone' => '555-300-4002',
                        'is_primary' => false,
                        'notes' => 'Coordina entregas y seguimiento de vehículos.',
                    ],
                );

                Vehicle::query()->updateOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'customer_id' => $customer->id,
                        'license_plate' => 'TNR-101',
                    ],
                    [
                        'make' => 'Toyota',
                        'model' => 'Hilux',
                        'year' => 2022,
                        'color' => 'Blanco',
                        'fuel_type' => 'Diésel',
                        'transmission' => 'Manual',
                        'hologram' => '0',
                        'is_active' => true,
                        'notes' => 'Unidad de servicio.',
                    ],
                );

                Vehicle::query()->updateOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'customer_id' => $customer->id,
                        'license_plate' => 'TNR-102',
                    ],
                    [
                        'make' => 'Nissan',
                        'model' => 'NP300',
                        'year' => 2021,
                        'color' => 'Gris',
                        'fuel_type' => 'Gasolina',
                        'transmission' => 'Manual',
                        'hologram' => '1',
                        'is_active' => true,
                        'notes' => 'Unidad de reparto.',
                    ],
                );
            } else {
                Vehicle::query()->updateOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'customer_id' => $customer->id,
                        'license_plate' => $customer->email === 'mariana.lopez@example.com' ? 'MLP-201' : 'CRV-301',
                    ],
                    [
                        'make' => $customer->email === 'mariana.lopez@example.com' ? 'Mazda' : 'Kia',
                        'model' => $customer->email === 'mariana.lopez@example.com' ? 'CX-30' : 'Rio',
                        'year' => $customer->email === 'mariana.lopez@example.com' ? 2023 : 2020,
                        'color' => $customer->email === 'mariana.lopez@example.com' ? 'Rojo' : 'Azul',
                        'fuel_type' => 'Gasolina',
                        'transmission' => $customer->email === 'mariana.lopez@example.com' ? 'Automática' : 'Manual',
                        'hologram' => $customer->email === 'mariana.lopez@example.com' ? '00' : '2',
                        'is_active' => true,
                        'notes' => 'Vehículo principal del cliente.',
                    ],
                );
            }

            if ($users->isNotEmpty()) {
                CustomerNotes::query()->updateOrCreate(
                    [
                        'customer_id' => $customer->id,
                        'tenant_id' => $tenant->id,
                        'content' => 'Seguimiento inicial registrado por el equipo comercial.',
                    ],
                    [
                        'user_id' => $users->random()->id,
                    ],
                );

                CustomerNotes::query()->updateOrCreate(
                    [
                        'customer_id' => $customer->id,
                        'tenant_id' => $tenant->id,
                        'content' => 'Se confirmó interés en próximos servicios y se programó recordatorio.',
                    ],
                    [
                        'user_id' => $users->random()->id,
                    ],
                );
            }

            return $customer;
        });

        if ($users->isNotEmpty()) {
            $extraCustomers = Customer::factory()
                ->count(4)
                ->for($tenant)
                ->create();

            $customers = $customers->merge($extraCustomers);

            $customers->each(function (Customer $customer) use ($tenant, $users): void {
                if ($customer->isCompany() && $customer->contacts()->doesntExist()) {
                    CustomerContact::factory()
                        ->count(2)
                        ->for($customer)
                        ->create();
                }

                if ($customer->interactionNotes()->doesntExist()) {
                    CustomerNotes::factory()
                        ->count(2)
                        ->for($customer)
                        ->for($tenant)
                        ->state(fn (): array => [
                            'user_id' => $users->random()->id,
                        ])
                        ->create();
                }

                if ($customer->vehicles()->doesntExist()) {
                    Vehicle::factory()
                        ->count(fake()->numberBetween(1, 2))
                        ->for($tenant)
                        ->for($customer)
                        ->create();
                }
            });
        }
    }
}
