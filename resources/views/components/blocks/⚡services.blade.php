
<?php

use App\Models\Block;
use App\Models\Page;
use App\Models\Service;
use App\Support\CurrentTenant;
use Livewire\Component;

new class extends Component
{
  public $services;
  public $page;

  public function mount(Block $block, Page $page): void
  {
    $services = $block->blockItems()
      ->where('is_active', true)
      ->orderBy('sort_order')
      ->get();
    $this->services = $services;
    $this->page     = $page;
    logger()->info('Services block mounted', ['services' => $services]);
  }
};
?>

<div
  class="mx-auto w-full max-w-[var(--container-width)]"
  style="font-family: var(--font-body);"
  >
  <p
    class="text-xl"
    style="color: var(--accent); font-family: var(--font-heading);"
    >
    Nuestros Servicios
  </p>
  <div class="grid grid-cols-1 gap-6 py-2 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($services as $service)
      <x-service-card :service="$service" />
    @empty
      <p>No hay servicios disponibles.</p>
    @endforelse
  </div>

</div>
