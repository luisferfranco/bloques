<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            [
                'name' => 'Plan Gratuito',
                'slug' => 'free',
                'pretitle' => 'Gratis',
                'description' => 'El plan perfecto para los talleres que quieren iniciar probando nuestra tecnología

---

* Cuatro páginas **Home**, **Nosotros**, **Servicios** y **Contacto**
* Tu propia página hospedada en nuestros servidores
* Soporte Técnico por Correo Electrónico
* Totalmente gratuito
* Inicia en minutos',
                'is_active' => true,
                'cta_text' => 'Comenzar',
                'cta_url' => '#',
                'sort_order' => 1,
            ],

            [
                'name' => 'Presencia Profesional',
                'slug' => 'pagebuilder',
                'pretitle' => 'Constructor sin código',
                'description' => 'Componentes avanzados de mercadotectnia para talleres

---

* Todas las características del plan gratuito
* Páginas adicionales ilimitadas
* Componentes avanzados (galería, antes y después, testimonios, etc.)
* Soporte Técnico Prioritario
* Todos los componentes que se vayan agregando en el futuro

**Prueba gratuita de 14 días**. Empieza en minutos. **No requieres de tarjeta de crédito**, cancela cuando quieras.',
                'badge' => 'Recomendado',
                'billing_type' => 'subscription',
                'sort_order' => 2,
                'monthly_price' => 300,
                'yearly_price' => 3000,
                'cta_text' => 'Actualizar',
                'cta_url' => '#',
                'is_active' => true,
                'is_featured' => true,
            ],

            [
                'name' => 'Servicios Personalizados',
                'slug' => 'custom',
                'pretitle' => '¡Llámanos!',
                'description' => 'Soluciones personalizadas para talleres que requieren funcionalidades específicas

---

* Integraciones personalizadas
* Soporte Técnico Prioritario
* Los servicios incluyen entre otros: gestión de dominio personalizado, desarrollo de funcionalidades a medida, campañas publicitarias online
                ',
                'is_active' => true,
                'cta_text' => 'Contacta para cotizar',
                'cta_url' => '#',
            ],

            [
                'name' => 'CRM',
                'slug' => 'crm',
                'pretitle' => 'Gestión de Clientes',
                'description' => 'Herramientas de CRM para talleres que desean gestionar sus clientes de manera eficiente',
                'description' => 'Herramientas de Gestión de Clientes para talleres que desean gestionar la relación con sus clientes y aliados de formas efectivas para **incrementar la facturación**.

---

* Todas las características del plan **Presencia Profesional**
* Catálogo de clientes con información clave
* Catálogo de automóviles
* Gestión del estado de la reparación
* Recordatorios inteligentes mediante correo electrónico o WhatsApp (citas, mantenimientos, hoy no circula, recordatorios de mantenimiento, etc.)
* Diversas Integraciones
* Soporte Técnico Prioritario

Inicia en diez minutos, cancela cuando quieras, prueba de 14 días disponible, **no requiere tarjeta de crédito**. Si decides no quedarte en el plan, podrás descargar tu información.',
                'badge' => 'PRO',
                'billing_type' => 'subscription',
                'sort_order' => 4,
                'monthly_price' => 1000,
                'yearly_price' => 10000,
                'cta_text' => 'Actualizar',
                'cta_url' => '#',
                'is_active' => true,
                'is_featured' => true,
            ],

            [
                'name' => 'Gestión de Dominio Propio',
                'slug' => 'domain',
                'description' => 'Compramos y gestionamos tu dominio propio para que tengas tu dirección propia en Internet

---

* Incluye todo lo que ofrece el plan **Presencia Profesional**
* Registro de tu propia dirección de Internet. Por ejemplo https://mi-taller.com.mx en vez de https://progarage.mx/mi-taller
* Eliminamos cualquier anuncio de nuestra plataforma en tu página (Marca Blanca)
* Renovación de tu dirección de Internet.
* Soporte Técnico Prioritario',
                'badge' => 'PRO',
                'billing_type' => 'subscription',
                'sort_order' => 4,
                'monthly_price' => 500,
                'yearly_price' => 5000,
                'cta_text' => 'Actualizar',
                'cta_url' => '#',
                'is_active' => true,
                'is_featured' => true,

            ],
        ];

        foreach ($offers as $offer) {
            Offer::updateOrCreate(
                ['slug' => $offer['slug']],
                $offer
            );
        }
    }
}
