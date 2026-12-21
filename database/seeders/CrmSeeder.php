<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerContact;
use App\Models\CustomerNotes;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class CrmSeeder extends Seeder
{
    /**
     * Seed example CRM data for the default tenant.
     */
    public function run(): void
    {
        $tenant = Tenant::query()
            ->where('slug', 'default-tenant')
            ->firstOrFail();

        if (Customer::query()->where('tenant_id', $tenant->getKey())->exists()) {
            return;
        }

        $user = User::query()
            ->where('email', 'luisferfranco@gmail.com')
            ->first()
            ?? User::query()->first();

        $individuals = Customer::factory()
            ->count(8)
            ->individual()
            ->for($tenant, 'tenant')
            ->create();

        $companies = Customer::factory()
            ->count(5)
            ->company()
            ->for($tenant, 'tenant')
            ->create();

        $companies->each(function (Customer $company): void {
            CustomerContact::factory()
                ->count(fake()->numberBetween(1, 3))
                ->for($company)
                ->create();

            $company->contacts()->orderBy('id')->first()?->update(['is_primary' => true]);
        });

        $individuals
            ->concat($companies)
            ->each(function (Customer $customer) use ($tenant, $user): void {
                $factory = CustomerNotes::factory()
                    ->count(fake()->numberBetween(1, 5))
                    ->for($customer)
                    ->for($tenant, 'tenant');

                if ($user) {
                    $factory = $factory->for($user, 'user');
                }

                $factory->create();
            });
    }
}
