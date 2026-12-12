<?php

namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        'name' => 'Plan Gratuito',
        'slug' => 'free',
        'pretitle' => 'Gratis',
        'description' => 'El plan perfecto para los talleres que quieren iniciar probando nuestra tecnología

---

* Cuatro páginas **Home**, **Nosotros**, **Servicios** y **Contacto**
* Soporte Técnico por Correo Electrónico
        ',
        'is_active' => true,
        'button_text' => 'Comenzar',
        'button_url' => '#',
      ],
      [
        'name' => 'Presencia Profesional',
        'slug' => 'pagebuilder',
        'pretitle' => 'Constructor sin código',
        'description' => 'Componentes avanzados de mercadotectnia para talleres

---

* Todas las características del plan gratuito
* Páginas adicionales ilimitadas
* Soporte Técnico Prioritario',
        'is_active' => true,
        'is_featured' => true,
        'button_text' => 'Actualizar',
        'button_url' => '#',
      ],
      [
        'name' => 'Servicios Personalizados',
        'slug' => 'custom',
        'pretitle' => 'A medida',
        'description' => 'Soluciones personalizadas para talleres que requieren funcionalidades específicas

---

* Todas las características del plan profesional
* Integraciones personalizadas
* Soporte Técnico Dedicado
        ',
        'is_active' => true,
        'button_text' => 'Contactar',
        'button_url' => '#',
      ]
    ];

    foreach ($products as $product) {
      Product::updateOrCreate([
        'slug' => $product['slug']
      ], $product);
    }
  }
}
