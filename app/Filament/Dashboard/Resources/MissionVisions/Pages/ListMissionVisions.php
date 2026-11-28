<?php

namespace App\Filament\Dashboard\Resources\MissionVisions\Pages;

use App\Filament\Dashboard\Resources\MissionVisions\MissionVisionResource;
use App\Models\Block;
use App\Models\BlockType;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;

class ListMissionVisions extends ListRecords
{
  protected static string $resource = MissionVisionResource::class;

  public function mount(): void
  {
    parent::mount();

    $tenant = Filament::getTenant();

    $blockType = BlockType::where('slug', 'mission-vision')
      ->firstOrFail();

    $block = Block::firstOrCreate(
      [
        'tenant_id' => $tenant->id,
        'block_type_id' => $blockType->id,
      ],
      [
        'name' => 'Misión y Visión',
      ],
    );

    $this->redirect(
      MissionVisionResource::getUrl('edit', [
        'record' => $block,
      ])
    );
  }
}
