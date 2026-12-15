<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'slug' => 'pagebuilder',
                'name' => 'PageBuilder',
                'description' => 'Constructor de páginas sin código para talleres',
                'trial_days' => 14,
            ],
            [
                'slug' => 'crm',
                'name' => 'CRM',
                'description' => 'Sistema de gestión de relaciones con clientes para talleres',
                'trial_days' => 14,
            ],
            [
                'slug' => 'domain',
                'name' => 'Domain',
                'description' => 'Gestión de dominios para talleres',
                'trial_days' => 0,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate([
                'slug' => $product['slug'],
            ], $product);
        }

    }
}
