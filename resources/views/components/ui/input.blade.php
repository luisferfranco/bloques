@props(['prefix' => null, 'suffix' => null, 'error' => null, 'helper' => null])

<div>
  <div class="flex items-center rounded-md text-sm overflow-hidden border border-[var(--marketing-border)]">

    @if ($prefix)
      <span
        class="px-3 py-2.5 bg-[var(--marketing-surface)] text-[var(--marketing-muted)] whitespace-nowrap border-r border-[var(--marketing-border)]"
        >
        {{ $prefix }}
      </span>
    @endif

    <input
      {{ $attributes->merge(['class' => 'min-w-0 w-full bg-[var(--marketing-surface-highest)] px-3 py-2.5 text-sm border-0 focus:ring-0 focus:outline-none']) }}
    />

    @if ($suffix)
      <span
        class="px-3 py-2.5 bg-[var(--marketing-surface)] text-[var(--marketing-muted)] whitespace-nowrap border-l border-[var(--marketing-border)]"
        >
        {{ $suffix }}
      </span>
    @endif
  </div>
  @if (isset($helper))
    <p class="mt-1 text-sm text-[var(--marketing-muted)]">{{ $helper }}</p>
  @endif

  @if ($error)
    <p class="mt-1 text-sm text-red-600">{{ $error }}</p>
  @endif
</div>
