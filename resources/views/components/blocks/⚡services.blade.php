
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
  <h1 class="text-xl">Servicios</h1>

  <div class="grid grid-cols-1 gap-6 py-8 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($services as $service)
      <article class="p-4 rounded-xl bg-gray-500">
        <div class="flex gap-2 items-center justify-between">
          <div class="flex items-center justify-center w-8 h-8 rounded bg-gray-300">
            <x-lucide-wrench
              class="w-4 h-4"
              style="color: var(--accent)"
              />
          </div>

          <div>
            @if ($service->meta['pretitle'] ?? false)
              <p
                class="uppercase tracking-widest text-xs font-bold"
                style="color: var({{$service->meta['pretitle_color'] ? '--' . $service->meta['pretitle_color'] : '--primary' }});"
                >
                {{ $service->meta['pretitle'] }}
              </p>
            @endif
            <p style="font-family: var(--font-heading)">{{ $service->title }}</p>
          </div>

          @if ($service->meta['price'] ?? false)
            <div class="text-center">
              <p class="text-xs">DESDE</p>
              <p class="text-lg font-bold">{{ Number::format($service->meta['price'], 2) }}</p>
            </div>
          @endif
        </div>

        @if ($service->image)
          <img
            src="{{ asset('storage/' . $service->image) }}"
            alt="{{ $service->title }}"
            class="mt-4 rounded w-full h-48 object-cover"
            >
        @endif

        @if ($service->description ?? false)
          <p class="mt-4">{{ $service->description }}</p>
        @endif
      </article>
    @empty
      <p>No hay servicios disponibles.</p>
    @endforelse
  </div>

</div>
