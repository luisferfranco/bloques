<?php

use App\Models\Page;
use App\Models\Tenant;
use App\Models\ThemeVersion;
use App\Support\CurrentTenant;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
  public Tenant $tenant;
  public Page $page;
  public ThemeVersion $themeVersion;
  public $blocks;
  public array $themeTokens = [];
  public $googleFontsUrl = '';
  public $navigationPages;
  public ?string $faviconUrl = null;

  public $reservado;
  public $warning;

  public function mount(Tenant $tenant, ?Page $page = null):void
  {
    $this->tenant = $tenant->load('themeVersion');
    app(CurrentTenant::class)->set($this->tenant);

    $this->themeVersion = $this->tenant->themeVersion
      ?? abort(404, 'El tenant no tiene un tema asignado');

    $this->themeTokens = $this->tenant->themeVersion->tokens ?? [];
    $this->resolveThemeFonts();

    // verificar si el usuario firmado pertenece al tenant actual. La verificación se hace mediante la relación tenants del usuario
    $this->warning = auth()->check() && auth()->user()->tenants->contains($this->tenant->id) && !$this->tenant->is_published;

    // Si el taller no está publicado (is_published) y el usuario no pertenece al tenant, se mostrará el mensaje de "reservado"
    $this->reservado = !$this->warning && !$this->tenant->is_published;

    $this->page = $page
      ?? $tenant->pages()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->firstOrFail();

    abort_unless(
      $this->page->tenant_id === $tenant->id && $this->page->is_active,
      404
    );

    $this->navigationPages = $this->tenant->pages()
      ->where('is_active', true)
      ->orderBy('sort_order')
      ->get();

    $this->faviconUrl = $this->tenant->favicon
      ? Storage::disk('public')->url($this->tenant->favicon)
      : null;

    $this->blocks = $this->page->blocks()
      ->where('is_active', true)
      ->with('blockType')
      ->orderBy('sort_order')
      ->get();
  }

  public function hydrate(): void
  {
    app(CurrentTenant::class)->set($this->tenant);
  }

  private function resolveThemeFonts(): void
  {
    $this->googleFontsUrl = null;

    $defaultPreset = config('theme-fonts.default', 'inter');
    $presetId = $this->tenant->meta['typography']['preset'] ?? $defaultPreset;

    logger()->info('Preset ID: ' . $presetId);

    $preset = config("theme-fonts.presets.{$presetId}")
      ?? config("theme-fonts.presets.{$defaultPreset}");

    if (! $preset) {
      return;
    }

    $fontCategories = [
      'heading' => 'display',
      'body' => 'text',
      'mono' => 'mono',
    ];

    $families = [];

    foreach ($fontCategories as $key => $category) {
      $fontId = $preset[$key] ?? null;

      if (! $fontId) {
        continue;
      }

      $font = config("theme-fonts.{$category}.{$fontId}");

      if (! $font) {
        continue;
      }

      $families[$font['family']] = $font;

      $this->themeTokens["font-{$key}"] = sprintf(
        '"%s", %s',
        $font['family'],
        $category === 'mono' ? 'monospace' : 'sans-serif',
      );
    }
    logger()->info('Theme Tokens: ' . json_encode($this->themeTokens));

    $queries = [];

    foreach ($families as $font) {
      $weights = implode(';', $font['weights']);

      $queries[] = 'family='
        . rawurlencode($font['family'])
        . ':wght@'
        . $weights;
    }

    if ($queries !== []) {
      $this->googleFontsUrl = 'https://fonts.googleapis.com/css2?'
        . implode('&', $queries)
        . '&display=swap';
    }
  }

};
?>

<div>
  @if ($this->warning)
    <div
      class="w-full bg-yellow-500 p-8 flex justify-between items-center"
      >
      <x-lucide-alert-triangle class="w-8 h-8 text-red-800 mr-4" />
      <div class="flex-1">
        <p><strong>Atención:</strong></p>
        <p>El taller aún no está publicado, esta vista de edición únicamente la pueden ver los usuarios que pertenecen al negocio actual.</p>
        <p>Si deseas que sea visible para todo público, hazlo en el <a href="/dashboard/{{ $tenant->slug }}" class="text-indigo-600 hover:underline">panel de control</a>, en la sección de configuración.</p>
      </div>
    </div>
  @endif

  @if ($reservado)
    <div class="w-full md:max-w-3xl md:min-w-3xl h-screen flex items-center justify-center bg-[var(--color-background)] md:mx-auto">
      <div class="bg-gray-300 border border-gray-500 p-6 rounded-lg shadow-md">
        <a href="/" class="flex justify-center">
          <img src="/img/garagepro.png" class="h-24 w-auto mb-2">
        </a>
        <p>Esta dirección está reservada y en construcción, en unos días podras acceder a ella.</p>
        <p class="mt-4">Mientras tanto, explora nuestro <a href="/" class="text-indigo-600 hover:underline">sitio web</a>, y si tienes un taller, <a href="/register" class="text-indigo-600 hover:underline">regístrate</a> para ponerlo en nuestra plataforma.</p>
      </div>
    </div>
  @else
    <x-navbar
      :tenant="$tenant"
      :pages="$navigationPages"
      :current-page="$page"
      />

    @foreach ($this->blocks as $block)
      <livewire:dynamic-component
        :is="$block->blockType->component"
        :block="$block"
        :page="$page"
        :wire:key="'block-'.$block->id"
        />
    @endforeach
  @endif

</div>

@assets
  <style>
    :root {
      @php
        logger()->info('Theme Tokens:', $themeTokens);
      @endphp
      @foreach ($themeTokens as $key => $value)
        --{{ $key }}: {!! $value !!};
      @endforeach
    }
  </style>

  @if ($faviconUrl)
    <link rel="icon" href="{{ $faviconUrl }}">
  @endif

  @if ($googleFontsUrl !== '')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ $googleFontsUrl }}">
  @endif
@endassets