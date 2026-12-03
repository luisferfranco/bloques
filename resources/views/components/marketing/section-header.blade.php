@props(['title', 'pretitle' => null, 'subtitle' => null])

<div class="flex flex-col mb-4">
  @if($pretitle)
    <span class="font-label-sm text-xs text-[var(--marketing-accent)] uppercase font-bold tracking-wider">{{ $pretitle }}</span>
  @endif
  <h2 class="text-3xl font-bold font-display">{{ $title }}</h2>
  @if($subtitle)
    <p class="text-xs text-[var(--marketing-muted)]">{{ $subtitle }}</p>
  @endif
</div>

