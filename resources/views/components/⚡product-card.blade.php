<?php

use App\Models\Product;
use Livewire\Component;

new class extends Component
{
  public $product;

  public function mount($slug) {
    $this->product = Product::where('slug', $slug)
      ->where('is_active', true)
      ->first();
    if (!$this->product) {
      return;
    }
  }
};
?>

<div class="relative flex flex-col overflow-hidden rounded-2xl border-2 {{ $product->is_featured ? 'border-[var(--marketing-gradient-start)]' : 'border-[var(--marketing-border)]' }}  p-6 {{ $product->is_featured ? 'shadow-[0_8px_35px_rgba(255,107,0,0.16)]' : '' }}">
  {{-- Indicador destacado --}}
  @if($product->is_featured)
    <div class="absolute right-0 top-0 rounded-bl-xl bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] px-4 py-2 text-xs font-bold tracking-wide text-white shadow-lg">
      MÁS ELEGIDO
    </div>
  @endif

  @if($product->pretitle)
    <span class="mb-2 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider {{ $product->is_featured ? 'text-[var(--marketing-accent)]' : 'text-[var(--marketing-muted)]' }}">
      @if ($product->is_featured)
        <x-lucide-star class="h-3.5 w-3.5" />
      @endif
      {{ $product->pretitle }}
    </span>
  @endif

  <div class="flex justify-between">
    <p class="text-3xl text-[var(--marketing-foreground)] font-bold">
      {{ $product->name }}
    </p>
    @if ($product->monthly_price || $product->annual_price)
      <p class="text-2xl text-[var(--marketing-foreground)] font-bold">
        {{ $product->monthly_price ? '$' . number_format($product->monthly_price, 2) . '/mes' : '' }}
        {{ $product->annual_price ? '$' . number_format($product->annual_price, 2) . '/año' : '' }}
      </p>
    @endif
  </div>
  <div class="text-sm text-[var(--marketing-muted)] mt-2 markdown">
    {!! Str::of($product->description)->markdown() !!}
  </div>

  @if ($product->button_url && $product->button_text)
    <div class="mt-auto">
      <a href="{{ $product->button_url }}" class="mt-4 text-center block text-sm px-4 py-2 rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition">
        {{ $product->button_text }}
      </a>
    </div>
  @endif

</div>