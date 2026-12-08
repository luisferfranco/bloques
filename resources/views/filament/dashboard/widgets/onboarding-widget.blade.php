<x-filament-widgets::widget>
  <x-filament::section>
    <div class="space-y-4">
      <x-slot name="heading">
        ¡Tu taller ya tiene su espacio!
      </x-slot>

      <x-slot name="description">
        Tu taller ha sido creado junto con las páginas web mínimas que proveemos, pero para crear la página de contacto y configurar la vista de tu taller, requerimos que completes algunas cosas más. En la configuración podrás decidir cuándo publicar tu taller, es decir, que esté disponible en nuestra plataforma para que lo vea todo el público.
      </x-slot>

      <div style="display: grid; grid-template-columns: 1fr auto; gap: 0.75rem 2rem;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <x-filament::icon-button icon="lucide-hexagon" />
          <span>Logotipo</span>
        </div>
        @if (filled($tenant->logo))
          <x-filament::badge color="success">
            Configurado
          </x-filament::badge>
        @else
          <x-filament::badge color="danger">
            Pendiente
          </x-filament::badge>
        @endif

        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <x-filament::icon-button icon="lucide-map-pin-house" />
          <span>Dirección</span>
        </div>
        @if (filled($tenant->address))
          <x-filament::badge color="success">
            Configurada
          </x-filament::badge>
        @else
          <x-filament::badge color="danger">
            Pendiente
          </x-filament::badge>
        @endif

        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <x-filament::icon-button icon="lucide-phone" />
          <span>Teléfono</span>
        </div>
        @if (filled($tenant->phone))
          <x-filament::badge color="success">
            Configurado
          </x-filament::badge>
        @else
          <x-filament::badge color="danger">
            Pendiente
          </x-filament::badge>
        @endif

        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <x-filament::icon-button icon="lucide-message-circle" />
          <span>WhatsApp</span>
        </div>
        @if (filled($tenant->whatsapp))
          <x-filament::badge color="success">
            Configurado
          </x-filament::badge>
        @else
          <x-filament::badge color="danger">
            Pendiente
          </x-filament::badge>
        @endif

        <div style="display: flex; align-items: center; gap: 0.5rem;">
          <x-filament::icon-button icon="lucide-map-pin" />
          <span>Ubicación Geográfica</span>
        </div>
        @if (filled($tenant->lat) && filled($tenant->lon))
          <x-filament::badge color="success">
            Configurada
          </x-filament::badge>
        @else
          <x-filament::badge color="danger">
            Pendiente
          </x-filament::badge>
        @endif
      </div>

      <div style="margin-top: 1rem;">
        <x-filament::button href='/dashboard/{{ $tenant->slug }}/config' tag="a">
          Configurar mi taller
        </x-filament::button>
      </div>
    </div>
  </x-filament::section>
</x-filament-widgets::widget>
