
<?php

use App\Models\Block;
use App\Models\Service;
use App\Support\CurrentTenant;
use Livewire\Component;

new class extends Component
{
  public $services;

  public function mount(Block $block): void
  {
    $services = $block->blockItems()
      ->where('is_active', true)
      ->orderBy('sort_order')
      ->get();
    $this->services = $services;
    logger()->info('Services block mounted', ['services' => $services]);
  }
};
?>

<div
  class="mx-auto w-full max-w-[var(--container-width)]"
  style="font-family: var(--font-body);"
  >
  <div class="grid grid-cols-1 gap-6 py-8 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($services as $service)

      @php
        $descriptionItems = $service->description
          ? array_filter(
              array_map(
                'trim',
                preg_split('/\R/u', trim($service->description))
              )
            )
          : [];

        $pretitleColor = $service->meta['pretitle_color'] ?? 'primary';
      @endphp

      <article
        class="rounded-xl overflow-hidden p-5 flex flex-col gap-4"
        style="
          background: color-mix(in srgb, var(--foreground) 4%, var(--background));
          color: var(--foreground);
          border: 1px solid color-mix(in srgb, var(--foreground) 12%, transparent);
        "
      >
        {{-- Encabezado --}}
        <div class="flex items-center gap-3">

          {{-- Icono --}}
          <div
            class="shrink-0 flex items-center justify-center w-11 h-11 rounded-lg"
            style="
              background: color-mix(in srgb, var(--accent) 15%, var(--background));
              color: var(--accent);
            "
          >
            @if ($service->icon)
              <x-dynamic-component
                :component="$service->icon"
                class="w-5 h-5"
              />
            @else
              <x-lucide-wrench class="w-5 h-5" />
            @endif
          </div>

          {{-- Título y pre-título --}}
          <div class="flex-1 min-w-0">

            @if ($service->meta['pretitle'] ?? false)
              <span
                class="inline-flex items-center rounded-full px-2 py-1 mb-1 text-xs font-bold uppercase tracking-wider"
                style="
                  --badge-color: var(--{{ $pretitleColor }});
                  color: color-mix(in srgb, var(--badge-color) 75%, black);
                  background: color-mix(in srgb, var(--badge-color) 14%, white);
                "
              >
                {{ $service->meta['pretitle'] }}
              </span>
            @endif

            <h3
              class="font-semibold text-lg"
              style="font-family: var(--font-heading)"
            >
              {{ $service->title }}
            </h3>
          </div>

          {{-- Precio --}}
          @if ($service->meta['price'] ?? false)
            <div class="shrink-0 text-right">
              <p class="text-xs opacity-70">DESDE</p>
              <p class="text-lg font-bold">
                {{ Number::format($service->meta['price'], 2) }}
              </p>
            </div>
          @endif

        </div>

        {{-- Imagen --}}
        @if ($service->image)
          <img
            src="{{ asset('storage/' . $service->image) }}"
            alt="{{ $service->title }}"
            class="rounded-lg w-full h-48 object-cover"
          >
        @endif

        {{-- Descripción --}}
        @if ($descriptionItems)
          <ul class="flex flex-col gap-2 text-sm">
            @foreach ($descriptionItems as $item)
              <li class="flex items-start gap-2">
                <x-lucide-check
                  class="w-4 h-4 shrink-0 mt-0.5"
                  style="color: var(--accent)"
                />
                <span>{{ $item }}</span>
              </li>
            @endforeach
          </ul>
        @endif

      </article>


    @empty
      <p>No hay servicios disponibles.</p>
    @endforelse
  </div>

</div>
