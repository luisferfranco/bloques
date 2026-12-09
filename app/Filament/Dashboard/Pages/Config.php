<?php

namespace App\Filament\Dashboard\Pages;

use App\Models\ThemeVersion;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class Config extends EditTenantProfile
{
  public static function getLabel(): string
  {
    return 'Configuración';
  }

  public function form(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make('Publicar tu sitio')
          ->components([
            Toggle::make('is_published')
              ->label('Publicar sitio')
              ->helperText('Activa esta opción para que tu sitio web sea visible públicamente.')
          ]),
        Tabs::make('Tabs')
          ->tabs([
            Tab::make('Presentación')
              ->columns(2)
              ->schema([
                FileUpload::make('logo')
                  ->label('Logo')
                  ->image()
                  ->directory('logos')
                  ->visibility('public'),
                FileUpload::make('favicon')
                  ->label('Favicon')
                  ->image()
                  ->directory('favicons')
                  ->visibility('public'),
                Select::make('theme_version_id')
                  ->label('Tema')
                  ->options(
                    ThemeVersion::query()
                      ->where('is_published', true)
                      ->with('theme')
                      ->get()
                      ->mapWithKeys(fn (ThemeVersion $version) => [
                        $version->id => "{$version->theme->name} {$version->version}"
                      ])
                  ),
                Select::make('meta.typography.preset')
                  ->label('Combinación tipográfica')
                  ->options(
                    collect(config('theme-fonts.presets'))
                      ->mapWithKeys(fn (array $preset, string $key) => [
                        $key => $preset['name'],
                      ])
                      ->all()
                  )
                  ->required(),
              ]),
            Tab::make('Contacto')
              // ->description('Toda esta información es opcional, pero si la llenas, se presentará en tu página de contacto, para que los visitantes puedan comunicarse contigo fácilmente.')
              ->columns(2)
              ->schema([
                Textarea::make('address')
                  ->label('Dirección')
                  ->rows(5),
                Grid::make()
                  ->columns(1)
                  ->components([
                    TextInput::make('email')
                      ->label('Correo electrónico'),
                    TextInput::make('phone')
                      ->label('Teléfono'),
                    TextInput::make('whatsapp')
                      ->label('WhatsApp'),
                  ]),
              ]),
            Tab::make('Ubicación')
              // ->description('Si proporcionas estos datos, podremos mostrar la ubicación de tu negocio en un mapa.')
              ->columns(2)
              ->schema([
                TextInput::make('lat')
                  ->label('Latitud'),
                TextInput::make('lon')
                  ->label('Longitud'),
              ])
          ]),
      ]);
  }

  protected function getSaveFormAction(): Action
  {
    return parent::getSaveFormAction()
      ->label('Guardar Configuración')
      ->icon('lucide-save');
  }

  protected function getFormActions(): array
  {
    return [
      ...parent::getFormActions(),

      Action::make('preview')
        ->label('Previsualizar el sitio')
        ->icon('lucide-eye')
        ->url(fn (): string => url("/{$this->tenant->slug}"))
        ->openUrlInNewTab(),
    ];
  }

}