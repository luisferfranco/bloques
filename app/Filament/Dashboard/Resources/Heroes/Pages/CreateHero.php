<?php

namespace App\Filament\Dashboard\Resources\Heroes\Pages;

use App\Filament\Dashboard\Resources\Heroes\HeroResource;
use App\Models\BlockType;
use Filament\Resources\Pages\CreateRecord;

class CreateHero extends CreateRecord
{
  protected static string $resource = HeroResource::class;

  protected function mutateFormDataBeforeCreate(array $data): array
  {
    $data['block_type_id'] = BlockType::query()
      ->where('slug', 'hero')
      ->firstOrFail()
      ->id;

    return $data;
  }

}
