
<?php

use App\Models\Block;
use App\Models\Page;
use App\Models\Service;
use App\Support\CurrentTenant;
use Livewire\Component;

new class extends Component
{
  public $block;
  public $members;
  public $page;

  public function mount(Block $block, Page $page): void
  {
    $this->block   = $block;
    $this->members = $block->blockItems()
      ->where('is_active', true)
      ->orderBy('sort_order')
      ->get();
    $this->page     = $page;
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
    {{ $block->name }}
  </p>
  <div class="grid grid-cols-1 gap-6 py-2 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($members as $member)
      <x-blocks.team-card :member="$member" />
    @endforeach
  </div>

</div>
