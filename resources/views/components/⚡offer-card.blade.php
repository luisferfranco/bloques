<?php

use Livewire\Component;
use App\Models\Offer;

new class extends Component
{
  public $offer;

  public function mount($slug)
  {
    $this->offer = Offer::where('slug', $slug)
      ->where('is_active', true)
      ->first();
    if (!$this->offer) {
      return;
    }
  }
};
?>

<div class="relative flex flex-col overflow-hidden rounded-2xl border-2 {{ $offer->is_featured ? 'border-[var(--marketing-gradient-start)] bg-[var(--marketing-surface)]' : 'border-[var(--marketing-border)] bg-[var(--marketing-highest)]' }} px-6 py-10 {{ $offer->is_featured ? 'shadow-[0_8px_35px_rgba(255,107,0,0.16)]' : '' }}">
  {{-- Indicador destacado --}}
  @if($offer->badge)
    @if ($offer->is_featured)
      <div class="absolute right-0 top-0 rounded-bl-xl bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] px-4 py-2 text-xs font-bold tracking-wide text-white shadow-lg">
        {{ $offer->badge }}
      </div>
    @else
      <div class="absolute right-2 top-2 rounded bg-[var(--marketing-border)] px-2 py-1 text-xs text-[var(--marketing-muted)]">
        {{ $offer->badge }}
      </div>
    @endif
  @endif

  @if($offer->pretitle)
    <span class="mb-2 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider {{ $offer->is_featured ? 'text-[var(--marketing-accent)]' : 'text-[var(--marketing-muted)]' }}">
      @if ($offer->is_featured)
        <x-lucide-star class="h-3.5 w-3.5" />
      @endif
      {{ $offer->pretitle }}
    </span>
  @endif

  <div class="flex justify-between gap-3">
    <p class="text-3xl text-[var(--marketing-foreground)] font-bold">
      {{ $offer->name }}
    </p>
    @if ($offer->monthly_price || $offer->annual_price)
      <p class="text-2xl text-[var(--marketing-foreground)] font-bold">
        {{ $offer->monthly_price ? '$' . number_format($offer->monthly_price, 2) . '/mes' : '' }}
        {{ $offer->annual_price ? '$' . number_format($offer->annual_price, 2) . '/año' : '' }}
      </p>
    @endif
  </div>
  <div class="text-sm text-[var(--marketing-muted)] mt-2 markdown">
    {!! Str::of($offer->description)->markdown() !!}
  </div>

  @if ($offer->cta_text)
    <div class="mt-auto">
      <a href="{{ $offer->cta_url ?? "#" }}" class="mt-4 text-center block text-sm px-4 py-2 rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition flex gap-2 items-center justify-center">
        @if ($offer->cta_icon)
          <x-dynamic-component :component="$offer->cta_icon" class="w-5 h-5" />
        @endif
        {{ $offer->cta_text }}
      </a>
    </div>
  @endif

</div>