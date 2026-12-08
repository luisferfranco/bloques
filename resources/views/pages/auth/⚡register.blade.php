<?php

use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantService;
use Illuminate\Support\Facades\Auth;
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

  public function updatedSlug()
  {
    $this->slug = strtolower($this->slug);
    $this->slug = preg_replace('/[^a-z0-9-]/', '', $this->slug);
    // $this->slug = preg_replace('/-+/', '-', $this->slug); // Reemplaza múltiples guiones consecutivos por uno solo
    // $this->slug = trim($this->slug, '-'); // Elimina guiones al inicio y al final

    if (strlen($this->slug) < 5) {
      $this->addError('slug', 'El slug debe tener al menos 5 caracteres');
      return;
    }
    $this->resetErrorBag('slug');
  }

  public function registrar()
  {
    $this->validate([
      'taller'    => 'required|string|max:255',
      'nombre'    => 'required|string|max:255',
      'slug'      => 'required|string|min:5|unique:tenants,slug',
      'email'     => 'required|email|unique:users,email',
      'password'  => 'required|string|min:8',
    ]);

    $user = User::create([
      'name'      => $this->nombre,
      'email'     => $this->email,
      'is_active' => true,
      'password'  => bcrypt($this->password),
    ]);

    app(TenantService::class)->createTenant($this->taller, $this->slug, $user->id);
    $user->assignRole('OWNER');

    Auth::login($user, true);
    $this->redirect('/dashboard/{{ $slug }}');
  }
};
?>

<div class="flex items-center justify-center min-h-screen">
  <x-marketing.auth-navbar />

  <form
    class="flex flex-col min-w-3xl max-w-3xl justify-center"
    wire:submit='registrar'
    >
    <div class="flex items-center justify-between pb-6 mb-6 border-b border-[var(--marketing-border)]">
      <p class="font-bold text-[var(--marketing-foreground)]">Crear Cuenta</p>
      <div class="px-2 py-1 rounded bg-[var(--marketing-card-background)] text-[var(--marketing-muted)] border border-[var(--marketing-border)]">
        <a href="/login" class="text-[var(--marketing-accent)]">Iniciar Sesión</a>
      </div>
    </div>

    {{-- Tarjeta de Registro --}}
    <h1 class="text-3xl font-bold font-display">Crea tu taller digital en minutos</h1>
    <p class="mb-6 text-sm text-[var(--marketing-muted)]">Si ya tienes una cuenta en el sistema, por favor ingresa al sistema, puedes crear varios talleres aspciados a una sola cuenta de correo electrónico.</p>

    <div class="bg-[var(--marketing-card-background)] border border-[var(--marketing-border)] rounded-lg px-8 py-6 w-full">
      <div class="mb-4">
        <x-ui.label label="Nombre del taller" />
        <x-ui.input
          wire:model='taller'
          placeholder="Ej. Mendoza, Motores y Mecánicos"
          required
        />
      </div>

      <div class="mb-4">
        <x-ui.label label="Reserva tu enlace web" />
        <x-ui.input
          prefix="https://progarage.mx/"
          wire:model.live='slug'
          placeholder='mi-taller'
          required
          helper="Por favor utiliza únicamente minúsculas, números y guiones, deberá tener al menos cinco caracteres. El nombre deberá ser único en el sistema."
          :error="$errors->first('slug')"
          />
      </div>

      <div class="mb-4">
        <x-ui.label label="Nombre Completo" />
        <x-ui.input
          wire:model='nombre'
          required
          placeholder='Proporciona tu nombre completo'
          :error="$errors->first('nombre')"
          />
      </div>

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
        Crear mi taller gratis
        <x-lucide-wrench class="h-4 w-4 ml-2" />
      </button>

      <p class="mt-6 text-sm text-[var(--marketing-muted)]">Al registrarte, aceptas nuestros términos y condiciones del servicio, así como nuestro aviso de privacidad.</p>
    </div>

  </form>
</div>