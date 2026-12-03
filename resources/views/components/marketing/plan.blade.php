@props([
  'recommended' => false,
  'pretitle' => null,
  'title' => 'default',
  'description' => null,
  'price' => 0,
  'features' => [],
])

<div class="relative flex flex-col overflow-hidden rounded-2xl border-2 {{ $recommended ? 'border-[var(--marketing-gradient-start)]' : 'border-[var(--marketing-border)]' }}  p-6 {{ $recommended ? 'shadow-[0_8px_35px_rgba(255,107,0,0.16)]' : '' }}">

  {{-- Indicador destacado --}}
  @if($recommended)
    <div class="absolute right-0 top-0 rounded-bl-xl bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] px-4 py-2 text-xs font-bold tracking-wide text-white shadow-lg">
      MÁS ELEGIDO
    </div>
  @endif

  {{-- Encabezado --}}
  <div class="flex items-start justify-between gap-4 pt-5">
    <div class="min-w-0">
      @if($pretitle)
        <span class="mb-2 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider {{ $recommended ? 'text-[var(--marketing-accent)]' : 'text-[var(--marketing-muted)]' }}">
          @if ($recommended)
            <x-lucide-star class="h-3.5 w-3.5" />
          @endif
          {{ $pretitle }}
        </span>
      @endif

      <h3 class="font-display text-3xl font-bold text-[var(--marketing-foreground)]">{{ $title }}</h3>

      @if ($description)
        <p class="mt-2 text-sm leading-relaxed text-[var(--marketing-muted)]">{{ $description }}</p>
      @endif
    </div>

    {{-- Precio --}}
    <div class="shrink-0 text-right">
      <span class="font-display text-3xl font-extrabold tracking-tight {{ $recommended ? 'text-[var(--marketing-accent)]' : 'text-[var(--marketing-foreground)]'}}">
        {{ $price }}
      </span>
      <span class="block text-sm text-[var(--marketing-muted)]">MXN/mes</span>
    </div>
  </div>

  <div class="border-t border-[var(--marketing-border)] my-2"></div>

  <ul class="space-y-2 text-sm leading-relaxed text-[var(--marketing-muted)]">
    @foreach ($features as $feature)
      <li class="flex items-start gap-3">
        <x-lucide-circle-check class="mt-0.5 h-5 w-5 shrink-0 text-[var(--marketing-accent)]" />
        <span>{{ $feature }}</span>
      </li>
    @endforeach
  </ul>




  {{ $slot }}
</div>
