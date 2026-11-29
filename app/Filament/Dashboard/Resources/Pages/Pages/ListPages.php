<?php

namespace App\Filament\Dashboard\Resources\Pages\Pages;

use App\Filament\Dashboard\Resources\Pages\PageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPages extends ListRecords
{
  protected static string $resource = PageResource::class;

  protected function getHeaderActions(): array
  {
    return [
      CreateAction::make()
        ->label('Crear Página')
        ->icon('lucide-globe-plus'),
    ];
  }
}
