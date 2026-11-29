<?php

namespace App\Filament\Dashboard\Resources\Pages\Pages;

use App\Filament\Dashboard\Resources\Pages\PageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
      return [
        DeleteAction::make()
          ->label('Borrar Página')
          ->visible(fn ($record) => !in_array($record->name, ['inicio', 'nosotros', 'servicios', 'contacto']))
          ->icon('lucide-trash')
          ->modalHeading('Borrar la página')
          ->modalDescription('¿Estás seguro de que deseas borrar esta página? Esta acción no es reversible, sin embargo, no se borrarán los bloques asociados a esta página, con lo que no serán afectadas otras páginas.')
          ->modalSubmitActionLabel('Si, eliminar la página'),
      ];
    }
}
