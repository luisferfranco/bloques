<?php

use App\Filament\Dashboard\Pages\Config;
use Filament\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

new class extends Component implements HasSchemas
{
  use InteractsWithSchemas;

  public $tenant;

  public function mount($tenant)
  {
    $this->tenant = $tenant;
  }

  public function onboardingList(Schema $schema): Schema
  {
    return $schema
      ->record($this->tenant)
      ->columns(2)
      ->components([
        Placeholder::make('logo_text')
          ->label('Logo'),
        TextEntry::make('logo')
          ->hiddenLabel()
          ->state(fn ($record) => filled($record->logo) ? 'Configurado' : 'Pendiente')
          ->badge()
          ->color(fn ($state) => $state === 'Configurado' ? 'success' : 'danger'),
        Placeholder::make('address_text')
          ->label('Dirección'),
        TextEntry::make('address')
          ->hiddenLabel()
          ->state(fn ($record) => filled($record->address) ? 'Configurado' : 'Pendiente')
          ->badge()
          ->color(fn ($state) => $state === 'Configurado' ? 'success' : 'danger'),
        Placeholder::make('phone_text')
          ->label('Teléfono'),
        TextEntry::make('phone')
          ->hiddenLabel()
          ->state(fn ($record) => filled($record->phone) ? 'Configurado' : 'Pendiente')
          ->badge()
          ->color(fn ($state) => $state === 'Configurado' ? 'success' : 'danger'),
        Placeholder::make('whatsapp_text')
          ->label('WhatsApp'),
        TextEntry::make('whatsapp')
          ->hiddenLabel()
          ->state(fn ($record) => filled($record->whatsapp) ? 'Configurado' : 'Pendiente')
          ->badge()
          ->color(fn ($state) => $state === 'Configurado' ? 'success' : 'danger'),
        Placeholder::make('location_text')
          ->label('Ubicación'),
        TextEntry::make('location')
          ->hiddenLabel()
          ->state(fn ($record) => filled($record->lat) && filled($record->lon) ? 'Configurado' : 'Pendiente')
          ->badge()
          ->color(fn ($state) => $state === 'Configurado' ? 'success' : 'danger'),
        Placeholder::make('publicado_text')
          ->label('Sitio publicado'),
        TextEntry::make('publicado')
          ->hiddenLabel()
          ->state(fn ($record) => $record->is_published ? 'Configurado' : 'Pendiente')
          ->badge()
          ->color(fn ($state) => $state === 'Configurado' ? 'success' : 'danger'),

        Actions::make([
          Action::make('configure')
            ->label('Configurar')
            ->icon('lucide-cog')
            ->url(fn() => url(Config::getUrl()))
            ->button(),
          Action::make('viewSite')
            ->label('Ver sitio')
            ->icon('lucide-eye')
            ->url(fn() => url("/{$this->tenant->slug}"))
            ->button()
        ])
      ]);
  }
};
?>

<div>
  {{ $this->onboardingList }}
</div>