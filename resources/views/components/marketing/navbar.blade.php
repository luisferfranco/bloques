<header class="sticky top-0 z-50 border-b border-[#1c2636] bg-[#0b0f17]/90 shadow-[0_4px_20px_rgba(0,0,0,0.4)] backdrop-blur-xl">
  <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

    {{-- Logo --}}
    <a href="{{ url('/') }}" class="flex items-center gap-2">
      <img src="/img/garagepro.png" class="h-16 w-auto" />

      <span class="text-xl font-bold tracking-tight">
        blocks<span class="text-[#ff6b00]">.</span>
      </span>
    </a>

    {{-- Navegación escritorio --}}
    <div class="hidden items-center gap-8 md:flex">
      <a href="{{ url('/') }}" class="text-sm font-medium text-[#94a3b8] transition-colors hover:text-white">
        Inicio
      </a>

      <a href="{{ url('/#producto') }}" class="text-sm font-medium text-[#94a3b8] transition-colors hover:text-white">
        Producto
      </a>

      <a href="{{ url('/#precios') }}" class="text-sm font-medium text-[#94a3b8] transition-colors hover:text-white">
        Precios
      </a>
    </div>

    {{-- Acciones --}}
    <div class="hidden items-center gap-4 md:flex">
      <a href="{{ url('/login') }}"
        class="text-sm font-semibold text-[#ff6b00] transition-colors hover:text-[#ff9a52]">
        Ingresar
      </a>

      <a href="{{ url('/register') }}"
        class="rounded-lg bg-gradient-to-r from-[#ff7d1a] to-[#fba71f] px-5 py-2.5 text-sm font-bold text-white shadow-[0_4px_16px_rgba(255,107,0,0.25)] transition-all hover:brightness-110 hover:shadow-[0_4px_20px_rgba(255,107,0,0.4)]">
        Crear cuenta
      </a>
    </div>

    {{-- Menú móvil --}}
    <details class="relative md:hidden">
      <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg text-[#94a3b8] transition-colors hover:bg-[#16202e]">
        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6">
          <path d="M4 6h16M4 12h16M4 18h16"
            stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </summary>

      <div class="absolute right-0 top-14 w-64 rounded-xl border border-[#233146] bg-[#131b26] p-3 shadow-2xl">
        <div class="flex flex-col gap-1">
          <a href="{{ url('/') }}" class="rounded-lg px-3 py-3 text-sm text-[#cbd5e1] hover:bg-[#1c2636]">
            Inicio
          </a>

          <a href="{{ url('/#producto') }}" class="rounded-lg px-3 py-3 text-sm text-[#cbd5e1] hover:bg-[#1c2636]">
            Producto
          </a>

          <a href="{{ url('/#precios') }}" class="rounded-lg px-3 py-3 text-sm text-[#cbd5e1] hover:bg-[#1c2636]">
            Precios
          </a>

          <div class="my-2 border-t border-[#233146]"></div>

          <a href="{{ url('/login') }}" class="rounded-lg px-3 py-3 text-sm font-semibold text-[#ff6b00] hover:bg-[#1c2636]">
            Ingresar
          </a>

          <a href="{{ url('/register') }}"
            class="rounded-lg bg-gradient-to-r from-[#ff7d1a] to-[#fba71f] px-3 py-3 text-center text-sm font-bold text-white">
            Crear cuenta
          </a>
        </div>
      </div>
    </details>

  </nav>
</header>
