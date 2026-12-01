<?php

namespace App\Filament\Dashboard\Resources\Estadisticas\Pages;

use App\Filament\Dashboard\Resources\Estadisticas\EstadisticaResource;
use App\Models\BlockType;
use Filament\Resources\Pages\CreateRecord;

class CreateEstadistica extends CreateRecord
{
  protected static string $resource = EstadisticaResource::class;

  protected function mutateFormDataBeforeCreate(array $data): array
  {
    $data['block_type_id'] = BlockType::where('slug', 'stats')
      ->first()
      ->id;
    return $data;
  }
}
