<?php

namespace App\Filament\Dashboard\Resources\MissionVisions\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Schema;

class MissionVisionForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->statePath('data')
      ->columns(2)
      ->components([
        Textarea::make('meta.mission')
          ->label('Misión')
          ->rows(5),
        Textarea::make('meta.vision')
          ->label('Visión')
          ->rows(5),
      ]);
  }
}
