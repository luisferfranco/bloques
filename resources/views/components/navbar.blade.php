@props([
  'tenant',
  'pages',
  'currentPage',
])

@php
  use Illuminate\Support\Facades\Storage;

  $logoUrl = $tenant->logo
    ? Storage::disk('public')->url($tenant->logo)
    : null;

  $words = preg_split('/\s+/u', trim($tenant->name)) ?: [];

  $initials = collect($words)
    ->filter()
    ->take(2)
    ->map(fn ($word) => mb_substr($word, 0, 1))
    ->implode('');

  $initials = mb_strtoupper($initials ?: '?');
@endphp

<header
  x-data="{ open: false }"
  @keydown.escape.window="open = false"
  class="relative w-full border-b"
  style="
    background-color: var(--surface);
    color: var(--foreground);
    border-color: var(--border);
    box-shadow: var(--shadow-sm);
  "
>
  <div
    class="mx-auto flex w-full items-center justify-between"
    style="
      max-width: var(--container-width);
      min-height: 4.5rem;
      padding-inline: var(--page-padding-x);
    "
  >
    {{-- Tenant identity --}}
    <a
      href="{{ route('pages.home', ['tenant' => $tenant->slug]) }}"
      class="flex min-w-0 items-center gap-3"
      aria-label="{{ $tenant->name }} - Inicio"
    >
      @if ($logoUrl)
        <img
          src="{{ $logoUrl }}"
          alt="{{ $tenant->name }}"
          class="h-10 w-10 shrink-0 object-contain"
        >
      @else
        <span
          class="flex h-10 w-10 shrink-0 items-center justify-center font-semibold"
          style="
            background-color: var(--primary);
            color: var(--primary-foreground);
            border-radius: var(--radius-md);
          "
        >
          {{ $initials }}
        </span>
      @endif

      <span class="truncate font-semibold">
        {{ $tenant->name }}
      </span>
    </a>

    {{-- Desktop / Tablet navigation --}}
    <nav
      class="hidden items-center gap-1 md:flex"
      aria-label="Navegación principal"
    >
      @foreach ($pages as $navPage)
        @php
          $isActive = $currentPage->id === $navPage->id;

          $url = $loop->first
            ? route('pages.home', ['tenant' => $tenant->slug])
            : route('pages.show', [
                'tenant' => $tenant->slug,
                'page' => $navPage->slug,
              ]);
        @endphp

        <a
          href="{{ $url }}"
          @if ($isActive) aria-current="page" @endif
          class="rounded-md px-3 py-2 text-sm font-medium transition-colors tracking-wide"
          style="
            color: {{ $isActive
              ? 'var(--primary)'
              : 'var(--muted-foreground)' }};
            background-color: {{ $isActive
              ? 'var(--muted)'
              : 'transparent' }};
          "
        >
          {{ strtoupper($navPage->name) }}
        </a>
      @endforeach
    </nav>

    {{-- Mobile menu button --}}
    <button
      type="button"
      class="flex h-10 w-10 items-center justify-center rounded-md md:hidden"
      style="
        color: var(--foreground);
        background-color: var(--muted);
      "
      @click="open = !open"
      :aria-expanded="open.toString()"
      aria-controls="mobile-navigation"
      aria-label="Abrir o cerrar menú"
    >
      <svg
        x-show="!open"
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
      >
        <path d="M4 6h16M4 12h16M4 18h16"/>
      </svg>

      <svg
        x-cloak
        x-show="open"
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
      >
        <path d="m18 6-12 12M6 6l12 12"/>
      </svg>
    </button>
  </div>

  {{-- Mobile navigation --}}
  <nav
    id="mobile-navigation"
    x-cloak
    x-show="open"
    x-transition
    class="border-t md:hidden"
    style="border-color: var(--border);"
    aria-label="Navegación móvil"
  >
    <div
      class="mx-auto flex flex-col gap-1"
      style="
        max-width: var(--container-width);
        padding: 0.75rem var(--page-padding-x);
      "
    >
      @foreach ($pages as $navPage)
        @php
          $isActive = $currentPage->id === $navPage->id;

          $url = $loop->first
            ? route('pages.home', ['tenant' => $tenant->slug])
            : route('pages.show', [
                'tenant' => $tenant->slug,
                'page' => $navPage->slug,
              ]);
        @endphp

        <a
          href="{{ $url }}"
          @if ($isActive) aria-current="page" @endif
          @click="open = false"
          class="rounded-md px-4 py-3 text-sm font-medium"
          style="
            color: {{ $isActive
              ? 'var(--primary)'
              : 'var(--foreground)' }};
            background-color: {{ $isActive
              ? 'var(--muted)'
              : 'transparent' }};
          "
        >
          {{ $navPage->name }}
        </a>
      @endforeach
    </div>
  </nav>
</header>
