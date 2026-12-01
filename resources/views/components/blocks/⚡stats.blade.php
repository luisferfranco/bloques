
<?php

use App\Models\Block;
use App\Models\Page;
use App\Models\Service;
use App\Support\CurrentTenant;
use Livewire\Component;

new class extends Component
{
  public $stats;
  public $page;

  public function mount(Block $block, Page $page): void
  {
    $stats = $block->blockItems()
      ->where('is_active', true)
      ->orderBy('sort_order')
      ->get();
    $this->stats = $stats;
    $this->page  = $page;
  }
};
?>

<div
  class="mx-auto w-full max-w-[var(--container-width)]"
  style="font-family: var(--font-body);"
  >
  <div class="grid grid-cols-3 gap-6 py-2">
    @forelse ($stats as $stat)
      <div
        class="flex flex-col items-center justify-center text-center
              min-h-32 p-4 rounded-xl shadow-md
              bg-[var(--card-background)]
              text-[var(--foreground)]"
        >
        @if (!empty($stat->meta['heading']))
          <h3 class="text-sm font-medium opacity-80">
            {{ $stat->meta['heading'] }}
          </h3>
        @endif

        <p
          class="text-3xl font-bold tracking-tight"
          style="font-family: var(--font-heading); color: var(--primary)"
          >
          {{ $stat->meta['stat'] ?? '' }}
        </p>

        @if (!empty($stat->meta['footer']))
          <p class="text-sm opacity-70">
            {{ $stat->meta['footer'] }}
          </p>
        @endif
      </div>
    @empty
      <p>No hay estadísticas disponibles.</p>
    @endforelse
  </div>

</div>
