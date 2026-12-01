<?php

namespace App\Filament\Dashboard\Resources\Estadisticas\Pages;

use App\Filament\Dashboard\Resources\Estadisticas\EstadisticaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEstadistica extends EditRecord
{
  protected static string $resource = EstadisticaResource::class;

  protected function getHeaderActions(): array
  {
    return [
      DeleteAction::make()
        ->label('Borrar Grupo de Estadística')
        ->icon('lucide-trash')
        ->modalHeading('Confirmar Borrado')
        ->modalDescription('¿Estás seguro de que deseas borrar este grupo de estadística? Esta acción no es reversible. Se borrará el grupo y todas las estadísticas asociadas. Si tienes dudas, es mejor desactivar el grupo en la página de Estadísticas')
        ->modalButton('Borrar'),
    ];
  }
}
