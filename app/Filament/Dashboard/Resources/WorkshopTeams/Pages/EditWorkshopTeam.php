<?php

namespace App\Filament\Dashboard\Resources\WorkshopTeams\Pages;

use App\Filament\Dashboard\Resources\WorkshopTeams\WorkshopTeamResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWorkshopTeam extends EditRecord
{
  protected static string $resource = WorkshopTeamResource::class;

  protected function getHeaderActions(): array
  {
    return [
    ];
  }
}
