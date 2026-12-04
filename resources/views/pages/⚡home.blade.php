<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.marketing')]
class extends Component
{
    //
};
?>

<div>
  {{-- Info Pill --}}
  <section class="mt-2 flex justify-center">
    <div class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#16202e] border border-[#2b394e] text-xs">
      <span class="text-[#ff6b00] font-bold">⚡</span>
      <span class="tracking-widest uppercase text-[#f8fafc] font-semibold">La plataforma #1 para talleres mecánicos</span>
    </div>
  </section>

  {{-- Hero --}}
  <section class="mt-2 px-2">
    <h1 class="font-bold font-display text-4xl text-center">Tu Taller en Internet</h1>
    <h1 class="font-semibold font-display text-4xl text-center text-[var(--marketing-accent)]">sin líos ni código</h1>
    <p class="mt-2 text-center text-[var(--marketing-muted)] text-sm">
      Conecta tu taller con clientes potenciales y gestiona tu negocio de manera eficiente. Empieza hoy mismo, <span class="font-bold">gratis</span>, sin tarjeta de crédito y lleva tu taller al siguiente nivel.
    </p>
    <div class="mt-6 flex flex-col justify-center items-center gap-1">
      <a href="#" class="px-4 py-2 rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition">
        Crear mi web grátis
        <x-lucide-arrow-right class="inline-block w-4 h-4 ml-2" />
      </a>
      <p class="mt-2 text-xs text-[var(--marketing-muted)] text-center">
        <span class="font-bold text-[var(--marketing-accent)]">
          <x-lucide-shield class="inline-block w-3 h-3 mr-1" />
        </span>
        Gratis de por vida - 14 días de prueba premium - sin tarjeta de crédito - alta en 5 minutos
      </p>
    </div>
  </section>

  {{-- Taller demo --}}
  <section class="mt-12 px-2">
    <div class="bg-[var(--marketing-card-container-background)] p-2 rounded-xl border border-[var(--marketing-accent)]/50">
      {{-- Heading de tarjeta --}}
      <div class="flex items-center justify-between gap-1">
        <x-lucide-engine class="w-8 h-8 p-2 bg-[var(--marketing-card-background)] text-[var(--marketing-accent)] rounded" />
        <div>
          <h1 class="font-bold font-display text-lg">Motor Mendoza Norte</h1>
          <p class="text-xs text-[var(--marketing-muted)]">C/Alcalá 143, Edo. Mex.</p>
        </div>
        <div class="flex gap-1 text-xs">
          <x-lucide-star class="w-4 h-4 text-[var(--marketing-accent)]" />
          <span>4.9</span>
          <span class="text-xs text-[var(--marketing-muted)]">(120)</span>
        </div>
      </div>

      <div class="flex gap-1 justify-between items-center">
        <div class="flex flex-col items-center justify-center w-32 min-h-32 rounded bg-[var(--marketing-card-background)] p-4 text-center">
          <x-lucide-cylinder class="w-4 h-4 mx-auto mb-1 text-[var(--marketing-accent)]" />
          <p class="font-bold text-sm text-[var(--marketing-foreground)]">Cambio de Aceite</p>
          <p class="text-xs text-[var(--marketing-muted)]">Desde 500MXP</p>
        </div>
        <div class="flex flex-col items-center justify-center w-32 min-h-32 rounded bg-[var(--marketing-card-background)] p-4 text-center">
          <x-lucide-cylinder class="w-4 h-4 mx-auto mb-1 text-[var(--marketing-accent)]" />
          <p class="font-bold text-sm text-[var(--marketing-foreground)]">Cambio de Aceite</p>
          <p class="text-xs text-[var(--marketing-muted)]">Desde 500MXP</p>
        </div>
        <div class="flex flex-col items-center justify-center w-32 min-h-32 rounded bg-[var(--marketing-card-background)] p-4 text-center">
          <x-lucide-cylinder class="w-4 h-4 mx-auto mb-1 text-[var(--marketing-accent)]" />
          <p class="font-bold text-sm text-[var(--marketing-foreground)]">Cambio de Aceite</p>
          <p class="text-xs text-[var(--marketing-muted)]">Desde 500MXP</p>
        </div>
      </div>

      <div class="flex items-center justify-center mt-4">
        <a href="#" class="px-4 py-2 text-xs rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition">
          Visita el taller demo
          <x-lucide-arrow-right class="inline-block w-4 h-4 ml-2" />
        </a>
      </div>

    </div>
  </section>

  {{-- Estadísticas --}}
  <section class="mt-12 p-2 bg-[var(--marketing-surface)] border-y border-[var(--marketing-border)]">
    <div class="grid grid-cols-2 gap-2">
      <div class="bg-[var(--marketing-card-container-background)] p-2 rounded-xl border border-[var(--marketing-card-border)]/50 w-full text-center">
        <h2 class="font-bold text-lg text-[var(--marketing-foreground)]">+1,200</h2>
        <p class="text-xs text-[var(--marketing-muted)]">Clientes satisfechos</p>
      </div>
      <div class="bg-[var(--marketing-card-container-background)] p-2 rounded-xl border border-[var(--marketing-card-border)]/50 w-full text-center">
        <h2 class="font-bold text-lg text-[var(--marketing-foreground)]">4.90/5.0</h2>
        <p class="text-xs text-[var(--marketing-muted)]">Calificación promedio</p>
      </div>
      <div class="col-span-2 bg-[var(--marketing-card-container-background)] p-2 rounded-xl border border-[var(--marketing-card-border)] w-full text-center">
        <h2 class="font-bold text-lg text-[var(--marketing-accent)]">10 min</h2>
        <p class="text-xs text-[var(--marketing-muted)]">Tiempo promedio para crear tu página</p>
      </div>

    </div>
  </section>

  {{-- Como funciona --}}
  <section class="mt-12 px-2 flex flex-col gap-2">
    {{-- Como funciona - header --}}
    <x-marketing.section-header
      pretitle="Rápido y sin dolores de cabeza"
      title="Cómo digitalizar tu taller en 3 pasos"
    />

    {{-- Como funciona - Pasos --}}
    <div class="flex flex-col gap-2">
      <!-- Step 1 -->
      <div class="flex gap-2 items-start bg-[var(--marketing-surface)] border border-[var(--marketing-border)] p-2 rounded-xl shadow-md">
        <div class="w-10 h-10 rounded-full bg-[#ff6b00] text-white flex items-center justify-center font-bol d text-headline-sm shrink-0 shadow-[0_0_12px_rgba(255,107,0,0.4)]">
          1
        </div>
        <div class="flex flex-col gap-0.5">
          <h3 class="font-headline-sm text-headline-sm font-bold text-white">Crea tu cuenta y reserva tu enlace</h3>
          <p class="font-body-sm text-sm text-[var(--marketing-muted)]">
            Elige <strong class="text-white">talleres.com/tu-taller</strong> y asegura el nombre de tu marca antes de que lo haga otro taller.
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="flex gap-2 items-start bg-[var(--marketing-surface)] border border-[var(--marketing-border)] p-2 rounded-xl shadow-md">
        <div class="w-10 h-10 rounded-full bg-[var(--marketing-surface-high)] border border-[var(--marketing-border)] text-white flex items-center justify-center font-bold text-headline-sm shrink-0">
          2
        </div>
        <div class="flex flex-col gap-0.5">
          <h3 class="font-headline-sm text-headline-sm font-bold text-white">Personaliza tu taller con nuestro Site-Builder</h3>
          <p class="font-body-sm text-sm text-[var(--marketing-muted)]">
            Sube tu logotipo, teléfono, tus servicios habituales (mecánica, neumáticos, chapa) y fotos del taller mediante módulos listos para usar.
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="flex gap-2 items-start bg-[var(--marketing-surface)] border border-[var(--marketing-border)] p-2 rounded-xl shadow-md">
        <div class="w-10 h-10 rounded-full bg-[var(--marketing-surface-high)] border border-[var(--marketing-border)] text-white flex items-center justify-center font-bold text-headline-sm shrink-0">
          3
        </div>
        <div class="flex flex-col gap-0.5">
          <h3 class="font-headline-sm text-headline-sm font-bold text-white">Publica tu sitio y recibe clientes</h3>
          <p class="font-body-sm text-sm text-[var(--marketing-muted)]">
            Pega tu enlace en tu ficha de Google Maps, tarjetas y redes sociales. Te proporcionaremos también un código QR para que tus clientes puedan acceder fácilmente. Cada solicitud entra directamente a tu WhatsApp con marca y matrícula.
          </p>
        </div>
      </div>
    </div>
  </section>

  {{-- Herramientas para crecer --}}
  <section class="mt-12 p-2 bg-[var(--marketing-surface)] border-y border-[var(--marketing-border)]">
    {{-- Header de sección --}}
    <x-marketing.section-header
      title="Herramientas para hacer crecer tu facturación."
      pretitle="Pensando para mecánicos reales"
    />

    {{-- Lista de herramientas --}}
    <div class="flex flex-col gap-2">

      <x-marketing.feature
        title="Constructor Visual Automotriz"
        icon="lucide-wallpaper"
        description="Sin configuraciones complejas de WordPress ni plugins raros. Diseñado con bloques para el marketing de negocios del sector automotriz."
      />

      <x-marketing.feature
        title="Cita Inteligente por WhatsApp"
        icon="lucide-bot-message-square"
        description="El cliente rellena matrícula, modelo y problema en 3 clics y recibes un WhatsApp perfectamente formateado listo para presupuestar sin llamadas interminables."
      />

      <x-marketing.feature
        title="Posicionamiento SEO Local Automático"
        icon="lucide-bridge"
        description="Tu página carga en menos de 0.8 segundos y viene indexada para búsquedas como 'taller mecánico cerca de mí' o 'revisión coche en [tu ciudad]'."
      />
      <x-marketing.feature
        title="Galería Antes y Después"
        icon="lucide-git-compare-arrows"
        description="Muestra trabajos impecables de chapa, pintura y reparación de motor. La mejor forma de generar confianza ciega en conductores exigentes."
      />
      <x-marketing.feature
        title="Gestión 100% desde el Celular"
        icon="lucide-tablet-smartphone"
        description="Gestiona tu taller desde cualquier lugar con tu móvil. Actualiza horarios, ofertas y sube fotos de trabajos sin necesidad de una computadora.."
      />
    </div>
  </section>

  {{-- Planes --}}
  <section class="mt-12 p-2">
    {{-- Header de sección --}}
    <x-marketing.section-header
      pretitle="Tarifas transparentes"
      title="Un plan para cada taller"
      subtitle="Sin letras pequeñas. Cancela cuando quieras."
    />

    {{-- Mensual/Anual --}}
    <div class="flex justify-center text-md mb-6">
      <div class="bg-[var(--marketing-surface)] border border-[var(--marketing-border)] p-1 rounded-full flex items-center gap-1">
        <button class="px-4 py-1.5 rounded-full bg-[var(--marketing-surface-highest)] text-white font-label-md text-label-md font-bold shadow-sm transition-all" id="btn-monthly" type="button">
          Mensual
        </button>
        <button class="px-4 py-1.5 rounded-full text-[var(--marketing-muted)] transition-all flex items-center gap-1" id="btn-annual" type="button">
          <span>Anual</span>
          <span class="bg-[var(--marketing-accent)] text-white text-xs px-1.5 py-0.5 rounded-full font-bold shadow-sm">-20%</span>
        </button>
      </div>
    </div>

    <div class="flex flex-col gap-5">
      <x-marketing.plan
        pretitle="Plan Gratuito"
        title="Free Forever!"
        description="Ideal para talleres que quieren probar nuestra tecnología para tener una presencia online básica."
        price="0.00"
        :features="[
          'Hasta cinco páginas configurables',
          'Bloques exclusivos para el marketing de taller como referenciales, equipo, listas de precios, etc.',
          'Integración básica con WhatsApp',
          'Galería HD de reparaciones (antes y después) y forografías del taller',
          'Estadísticas de visitas',
          'Soporte técnico prioritario por Correo Electrónico'
        ]"
      />
      <x-marketing.plan
        recommended="true"
        pretitle="Plan Recomendado"
        title="Rising Star"
        description="Distínguete de los demás talleres de tu zona."
        price="300.00"
        :features="[
          'Presencia online básica con tu propio enlace talleres.com/tu-taller',
          'Hasta tres páginas configurables (Inicio, Nosotros y Servicios), además de una página de contacto',
          'Acceso desde cualquier dispositivo móvil.'
        ]"
        >
        <div class="flex flex-col items-center">
          <a href="#" class="mt-4 block text-sm px-4 py-2 rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition">
            Inicia tu prueba de 14 días
            <x-lucide-road class="inline-block w-4 h-4 ml-2" />
          </a>
          <p class="text-xs mt-4 text-center text-[var(--marketing-muted)]">No necesitas tarjeta de crédito. Ponlo a funcionar en menos de 10 minutos. Sin compromisos de largo plazo. Una vez terminado el periodo de prueba, si no contratas, tu plan se migrará automáticamente al plan gratuito.</p>
        </div>

      </x-marketing.plan>
      <x-marketing.plan
        pretitle="Hay mucho más"
        title="Planes y Servicios personalizados"
        description="Llámanos para hacerte un plan a tu medida, algunos de los servicios adicionales que proveemos son:"
        price="Llamar"
        :features="[
          'Utilizar tu propio dominio tu-taller.com.mx sin marcas de progarage.com.mx., incluye configuración y alertas sobre tu dominio',
          'Campañas de publicidad en redes sociales.',
          'Mayor integración con WhatsApp',
          'Galerías de trabajos anteriores (mucho más almacenamiento).',
          'Bloques exclusivos para ti',
        ]"
        >
        <a href="#" class="mt-4 block px-4 py-2 rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition">
          <x-lucide-phone-call class="inline-block w-4 h-4 ml-2" />
          Contactanos
        </a>
      </x-marketing.plan>
</div>
  </section>

  {{-- Preguntas Frecuentes --}}
  <section class="mt-12 border-y border-[var(--marketing-border)] bg-[var(--marketing-surface)] px-4 py-16 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-3xl">

      {{-- Encabezado --}}
      <x-marketing.section-header
        pretitle="Dudas Frecuentes"
        title="Resolvemos tus preguntas"
      />

      {{-- Acordeones --}}
      <div class="space-y-3">

        <details class="group rounded-xl border border-[var(--marketing-border)] bg-[var(--marketing-card-background)] p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[var(--marketing-foreground)] marker:hidden">
            ¿Necesito conocimientos técnicos para crear mi sitio web?

            <x-lucide-chevron-down
              class="h-5 w-5 shrink-0 text-[var(--marketing-accent)] transition-transform duration-300 group-open:rotate-180" />
          </summary>

          <p class="mt-4 text-sm leading-relaxed text-[var(--marketing-muted)]">
            No. Blocks está diseñado para que puedas crear y administrar el sitio web de tu taller sin necesidad de programar. Podrás configurar tus páginas y personalizar su contenido desde un panel de administración.
          </p>
        </details>

        <details class="group rounded-xl border border-[var(--marketing-border)] bg-[var(--marketing-card-background)] p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[var(--marketing-foreground)] marker:hidden">
            ¿Qué incluye el plan gratuito?

            <x-lucide-chevron-down
              class="h-5 w-5 shrink-0 text-[var(--marketing-accent)] transition-transform duration-300 group-open:rotate-180" />
          </summary>

          <p class="mt-4 text-sm leading-relaxed text-[var(--marketing-muted)]">
            El plan gratuito te permite tener una presencia online básica para tu taller, con un enlace propio, páginas configurables y acceso desde dispositivos móviles. Es una buena forma de conocer Blocks antes de contratar un plan de pago.
          </p>
        </details>

        <details class="group rounded-xl border border-[var(--marketing-border)] bg-[var(--marketing-card-background)] p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[var(--marketing-foreground)] marker:hidden">
            ¿Puedo utilizar mi propio dominio?

            <x-lucide-chevron-down
              class="h-5 w-5 shrink-0 text-[var(--marketing-accent)] transition-transform duration-300 group-open:rotate-180" />
          </summary>

          <p class="mt-4 text-sm leading-relaxed text-[var(--marketing-muted)]">
            Sí. Con el plan Taller Estrella podrás conectar un dominio propio, como tutaller.com, para que tus clientes encuentren tu negocio con una dirección web personalizada.
          </p>
        </details>

        <details class="group rounded-xl border border-[var(--marketing-border)] bg-[var(--marketing-card-background)] p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[var(--marketing-foreground)] marker:hidden">
            ¿Puedo cambiar de plan más adelante?

            <x-lucide-chevron-down
              class="h-5 w-5 shrink-0 text-[var(--marketing-accent)] transition-transform duration-300 group-open:rotate-180" />
          </summary>

          <p class="mt-4 text-sm leading-relaxed text-[var(--marketing-muted)]">
            Sí. Puedes comenzar con el plan gratuito y pasar a un plan superior cuando necesites más funcionalidades para tu negocio.
          </p>
        </details>

        <details class="group rounded-xl border border-[var(--marketing-border)] bg-[var(--marketing-card-background)] p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[var(--marketing-foreground)] marker:hidden">
            ¿Mi sitio web funcionará en teléfonos móviles?

            <x-lucide-chevron-down
              class="h-5 w-5 shrink-0 text-[var(--marketing-accent)] transition-transform duration-300 group-open:rotate-180" />
          </summary>

          <p class="mt-4 text-sm leading-relaxed text-[var(--marketing-muted)]">
            Sí. Los sitios creados con Blocks están diseñados para adaptarse a teléfonos móviles, tabletas y computadoras, facilitando que tus clientes consulten tus servicios desde cualquier dispositivo.
          </p>
        </details>

        <details class="group rounded-xl border border-[var(--marketing-border)] bg-[var(--marketing-card-background)] p-5">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-[var(--marketing-foreground)] marker:hidden">
            ¿Blocks está diseñado únicamente para talleres mecánicos?

            <x-lucide-chevron-down
              class="h-5 w-5 shrink-0 text-[var(--marketing-accent)] transition-transform duration-300 group-open:rotate-180" />
          </summary>

          <p class="mt-4 text-sm leading-relaxed text-[var(--marketing-muted)]">
            Blocks está enfocado en negocios del sector automotriz. Además de talleres mecánicos, su propuesta puede adaptarse a llanteras, refaccionarias, autolavados y otros negocios relacionados.
          </p>
        </details>

      </div>

      {{-- Contacto --}}
      <div class="mt-10 text-center">
        <p class="text-sm text-[var(--marketing-muted)]">
          ¿No encuentras la respuesta que buscas?
        </p>

        <a href="/contacto"
          class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-[var(--marketing-accent)] transition-colors hover:text-[var(--marketing-accent-hover)]">
          Ponte en contacto con nosotros
          <x-dynamic-component component="lucide-arrow-up-right" class="h-4 w-4" />
        </a>
      </div>

    </div>
  </section>

</div>