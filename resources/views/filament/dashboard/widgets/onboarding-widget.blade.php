<x-filament-widgets::widget>
  <x-filament::section>
    <x-slot name="heading">
      ¡Tu taller ya tiene su espacio!
    </x-slot>

    <x-slot name="description">
      Tu taller ha sido creado junto con las páginas web mínimas que proveemos, pero para crear la página de contacto y configurar la vista de tu taller, requerimos que completes algunas cosas más. En la configuración podrás decidir cuándo publicar tu taller, es decir, que esté disponible en nuestra plataforma para que lo vea todo el público.
    </x-slot>

    <livewire:onboarding-infolist :tenant="$tenant" />
  </x-filament::section>
</x-filament-widgets::widget>
