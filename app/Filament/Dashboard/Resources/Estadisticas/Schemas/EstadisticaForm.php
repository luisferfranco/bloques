<?php

namespace App\Filament\Dashboard\Resources\Estadisticas\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EstadisticaForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->columns(1)
      ->components([
        Toggle::make('help')
          ->label('Ayuda sobre los campos')
          ->live()
          ->dehydrated(false),

        TextInput::make('name')
          ->label('Nombre')
          ->required()
          ->helperText(fn ($get) => $get('help')
            ? 'Nombre del grupo de estadísticas. Este es un nombre para ti, para que lo identifiques fácilmente. No se despliega en el sitio de tu aplicación.'
            : null
          ),
        Textarea::make('description')
          ->label('Descripción')
          ->rows(5)
          ->helperText(fn ($get) => $get('help')
            ? 'Descripción de la estadística. Esta es una descripción para ti, para que lo identifiques fácilmente. No se despliega en el sitio de tu aplicación.'
            : null
          ),
      ]);
  }
}
