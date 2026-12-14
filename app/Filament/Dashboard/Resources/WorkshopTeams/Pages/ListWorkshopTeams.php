<?php

namespace App\Filament\Dashboard\Resources\WorkshopTeams\Pages;

use App\Filament\Dashboard\Resources\WorkshopTeams\WorkshopTeamResource;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;
use App\Models\BlockType;
use App\Models\Block;

class ListWorkshopTeams extends ListRecords
{
  protected static string $resource = WorkshopTeamResource::class;

  public function mount(): void {
    parent::mount();

    $tenant = Filament::getTenant();
    $blockType = BlockType::where('slug', 'team')->first();

    $block = Block::firstOrCreate(
      [
        'tenant_id' => $tenant->id,
        'block_type_id' => $blockType->id,
      ],
      [
        'name' => 'Equipo',
      ]
    );

    $this->redirect(
      WorkshopTeamResource::getUrl('edit', [
        'record' => $block,
      ])
    );
  }
}
