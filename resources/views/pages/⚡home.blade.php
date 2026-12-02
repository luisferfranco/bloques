<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.marketing')]
class extends Component
{
    //
};
?>

<div>
  {{-- Info Pill --}}
  <section class="mt-2 flex justify-center">
    <div class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-[#16202e] border border-[#2b394e] text-xs">
      <span class="text-[#ff6b00] font-bold">⚡</span>
      <span class="tracking-widest uppercase text-[#f8fafc] font-semibold">La plataforma #1 para talleres mecánicos</span>
    </div>
  </section>

  {{-- Hero --}}
  <section class="mt-2 px-2">
    <h1 class="font-bold font-display text-4xl text-center">Tu Taller en Internet</h1>
    <h1 class="font-semibold font-display text-4xl text-center text-[var(--marketing-accent)]">sin líos ni código</h1>
    <p class="mt-2 text-center text-[var(--marketing-muted)] text-sm">
      Conecta tu taller con clientes potenciales y gestiona tu negocio de manera eficiente. Empieza hoy mismo, <span class="font-bold">gratis</span>, sin tarjeta de crédito y lleva tu taller al siguiente nivel.
    </p>
    <div class="mt-6 flex flex-col justify-center items-center gap-1">
      <a href="#" class="px-4 py-2 rounded-lg uppercase bg-gradient-to-r from-[var(--marketing-gradient-start)] to-[var(--marketing-gradient-end)] text-[var(--marketing-foreground)] font-semibold hover:bg-[var(--marketing-accent-hover)] transition">
        Crear mi web grátis
        <x-lucide-arrow-right class="inline-block w-4 h-4 ml-2" />
      </a>
      <p class="mt-2 text-xs text-[var(--marketing-muted)] text-center">
        <span class="font-bold text-[var(--marketing-accent)]">
          <x-lucide-shield class="inline-block w-3 h-3 mr-1" />
        </span>
        Gratis de por vida - 14 días de prueba premium - sin tarjeta de crédito - alta en 5 minutos
      </p>
    </div>
  </section>

</div>