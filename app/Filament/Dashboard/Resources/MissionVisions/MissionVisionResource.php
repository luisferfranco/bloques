<?php

namespace App\Filament\Dashboard\Resources\MissionVisions;

use App\Filament\Dashboard\Resources\MissionVisions\Pages\EditMissionVision;
use App\Filament\Dashboard\Resources\MissionVisions\Pages\ListMissionVisions;
use App\Filament\Dashboard\Resources\MissionVisions\Schemas\MissionVisionForm;
use App\Filament\Dashboard\Resources\MissionVisions\Tables\MissionVisionsTable;
use App\Models\Block;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MissionVisionResource extends Resource
{
  protected static ?string $model = Block::class;
  protected static ?string $modelLabel = 'Misión y Visión';
  protected static ?string $pluralModelLabel = 'Misión y Visión';
  protected static string|BackedEnum|null $navigationIcon = "lucide-target";
  protected static string|UnitEnum| null $navigationGroup = 'Bloques';
  protected static ?int $navigationSort = 2;

  public static function form(Schema $schema): Schema
  {
    return MissionVisionForm::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return MissionVisionsTable::configure($table);
  }

  public static function getRelations(): array
  {
    return [
      //
    ];
  }

  public static function getPages(): array
  {
    return [
      'index' => ListMissionVisions::route('/'),
      'edit' => EditMissionVision::route('/{record}/edit'),
    ];
  }

  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->where('tenant_id', Filament::getTenant()->getKey())
      ->whereHas('blockType', fn (Builder $query) =>
        $query->where('slug', 'mission-vision')
      );
  }
}
