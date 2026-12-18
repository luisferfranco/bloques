<?php

use App\Filament\Dashboard\Pages\Config;
use Filament\Actions\Action;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;
use App\Models\Product;
use App\Enums\SubscriptionStatus;
use App\Enums\Enums\BillingInterval;

new class extends Component implements HasSchemas, HasActions
{
  use InteractsWithSchemas;
  use InteractsWithActions;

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

        Placeholder::make('pagebuilder_trial')
          ->label('Prueba de Pagebuilder'),
        Action::make('startPagebuilderTrial')
          ->label('Iniciar prueba de 14 días')
          ->icon('lucide-gift')
          ->hidden(fn ($record) => $record
            ->subscriptions()
            ->where('product_id', Product::where('slug', 'pagebuilder')->first()->id)
            ->exists()
          )
          ->requiresConfirmation()
          ->modalHeading('Iniciar prueba gratuita de CRM')
          ->modalDescription('Al activar tu prueba gratuita tendrás acceso a las funciones Premium del constructor de páginas durante 14 días. Al finalizar este periodo, tu cuenta regresará automáticamente al plan gratuito si no has contratado una suscripción.')
          ->modalSubmitActionLabel('Iniciar prueba')
          ->action(function (Component $livewire) {
            $this->tenant->subscriptions()->create([
              'product_id'        => Product::where('slug', 'pagebuilder')->first()->id,
              'status'            => SubscriptionStatus::Trialing,
              'price_snapshot'    => 0,
              'trial_starts_at'   => now(),
              'trial_ends_at'     => now()->addDays(14),
            ]);
          })
          ->button(),

        Placeholder::make('crm_trial')
          ->label('Prueba de CRM de 14 días'),
        Placeholder::make('pagebuilder_trial_status')
          ->label(function ($record): string {
            $subscription = $record->subscriptions()
              ->where('product_id', Product::where('slug', 'pagebuilder')->first()->id)
              ->first();

            if ($subscription?->trial_ends_at < now()) {
              return 'Prueba finalizada';
            } else {
              return 'Días restantes: ' . round(-$subscription?->trial_ends_at->diffInDays(now())+1);
            }
          }),

        Action::make('startCrmTrial')
          ->label('Iniciar prueba de 14 días')
          ->icon('lucide-gift')
          ->requiresConfirmation()
          ->modalHeading('Iniciar prueba gratuita de CRM')
          ->modalDescription('Al activar tu prueba gratuita tendrás acceso a las funciones Premium del CRM durante 14 días. Al finalizar este periodo, tu cuenta regresará automáticamente al plan gratuito si no has contratado una suscripción.')
          ->modalSubmitActionLabel('Iniciar prueba')
          ->action(fn () => redirect()->to(
            url("/{$this->tenant->slug}/crm/trial")
          ))
          ->button(),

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
  <x-filament-actions::modals />
</div>