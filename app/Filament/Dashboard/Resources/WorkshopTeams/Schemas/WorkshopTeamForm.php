<?php

namespace App\Filament\Dashboard\Resources\WorkshopTeams\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Callout;

class WorkshopTeamForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Callout::make('Información')
          ->description('Este es un componente premium, puedes configurarlo, pero solo se desplegará en la página si tienes una suscripción activa (gratuita, o premium')
          ->info()
          ->columnSpanFull(),
        TextInput::make('name')
          ->label('Título')
          ->helperText('Título que se mostrará en la parte superior de la tarjeta')
          ->columnSpanFull(),
      ]);
  }
}
