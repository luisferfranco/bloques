@props([
  'title',
  'icon' => 'lucide-globe',
  'description',
])

<div class="bg-[var(--marketing-surface-high)] border border-[var(--marketing-border)] p-2 rounded-xl shadow-sm flex flex-col gap-2">
  <div class="w-10 h-10 rounded-lg bg-[var(--marketing-surface-highest)] border border-[var(--marketing-border)] flex items-center justify-center text-[var(--marketing-accent)]">
    <x-dynamic-component :component='$icon' class="w-6 h-6" />
  </div>
  <h4 class="font-display text-[var(--marketing-foreground)] font-bold text-white">{{ $title }}</h4>
  <p class="text-xs text-[var(--marketing-muted)]">{{ $description }}</p>
</div>
