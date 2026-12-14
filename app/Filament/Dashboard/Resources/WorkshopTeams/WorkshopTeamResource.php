<?php

namespace App\Filament\Dashboard\Resources\WorkshopTeams;

use App\Filament\Dashboard\Resources\WorkshopTeams\Pages\CreateWorkshopTeam;
use App\Filament\Dashboard\Resources\WorkshopTeams\Pages\EditWorkshopTeam;
use App\Filament\Dashboard\Resources\WorkshopTeams\Pages\ListWorkshopTeams;
use App\Filament\Dashboard\Resources\WorkshopTeams\Schemas\WorkshopTeamForm;
use App\Filament\Dashboard\Resources\WorkshopTeams\Tables\WorkshopTeamsTable;
use App\Models\WorkshopTeam;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Models\Block;
use App\Filament\Dashboard\Resources\WorkshopTeams\RelationManagers\BlockItemsRelationManager;
use App\Models\BlockType;

class WorkshopTeamResource extends Resource
{
  protected static ?string $model = Block::class;
  protected static ?string $modelLabel = 'equipo';
  protected static ?string $pluralModelLabel = 'equipos';
  protected static string|BackedEnum|null $navigationIcon = "lucide-user-group";
  protected static string|UnitEnum| null $navigationGroup = 'Bloques';
  protected static ?int $navigationSort = 50;

  protected static ?string $recordTitleAttribute = 'title';

  public static function form(Schema $schema): Schema
  {
    return WorkshopTeamForm::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return WorkshopTeamsTable::configure($table);
  }

  public static function getRelations(): array
  {
    return [
      BlockItemsRelationManager::class,
    ];
  }

  public static function getPages(): array
  {
    return [
      'index' => ListWorkshopTeams::route('/'),
      'edit' => EditWorkshopTeam::route('/{record}/edit'),
    ];
  }

  public static function getNavigationBadge(): ?string
  {
    return BlockType::where('slug', 'team')->first()?->is_premium
        ? 'PREMIUM'
        : null;
  }

  public static function getNavigationBadgeColor(): ?string
  {
    return 'warning';
  }
}
