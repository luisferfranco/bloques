<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.empty')]
class extends Component
{
  public $email;
  public $password;

  public function mount() {
    if (Auth::check()) {
      // Primer tenant del usuario
      $tenant = Auth::user()
        ->tenants()
        ->where('is_active', true)
        ->first();
      $this->redirect("/dashboard/{$tenant->slug}");
    }
  }

  public function login() {
    $credentials = $this->validate([
      'email' => 'required|email',
      'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials)) {
      $tenant = Auth::user()
        ->tenants()
        ->where('is_active', true)
        ->first();
      $this->redirect("/dashboard/{$tenant->slug}");
    } else {
      $this->addError('email', 'Credenciales incorrectas.');
    }
  }
};
?>

<div class="flex items-center justify-center min-h-screen">
  <x-marketing.auth-navbar />

  <div
    class="flex flex-col min-w-3xl max-w-3xl justify-center"
    >
    <div class="flex items-center justify-between pb-6 mb-6 border-b border-[var(--marketing-border)]">
      <p class="font-bold text-[var(--marketing-foreground)]">Iniciar Sesión</p>
      <div class="px-2 py-1 rounded bg-[var(--marketing-card-background)] text-[var(--marketing-muted)] border border-[var(--marketing-border)]">
        <a href="/register" class="text-[var(--marketing-accent)]">Crear Cuenta</a>
      </div>
    </div>

    <h1 class="text-3xl font-bold font-display mb-6">¡Bienvenido de Nuevo!</h1>

    <form
      class="bg-[var(--marketing-card-background)] border border-[var(--marketing-border)] rounded-lg px-8 py-6 w-full"
      wire:submit='login'
      >
      <div class="mb-4">
        <x-ui.label label="Correo electrónico" />
        <x-ui.input
          wire:model='email'
          required
          type="email"
          placeholder='correo@mi-taller.com'
          :error="$errors->first('email')"
          />
      </div>

      <div class="mb-4">
        <x-ui.label label="Contraseña" />
        <x-ui.input
          wire:model='password'
          type="password"
          required
          type="password"
          placeholder='********'
          :error="$errors->first('password')"
          />
      </div>

      <button
        type="submit"
        class="w-full px-2 py-1 bg-[var(--marketing-accent)] text-[var(--marketing-accent-foreground)] hover:opacity-90 rounded-md uppercase font-bold tracking-wide flex items-center justify-center"
        >
        Ingresar
        <x-lucide-square-arrow-right-enter class="h-4 w-4 ml-2" />
      </button>

    </form>


  </div>

</div>