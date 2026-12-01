<?php

namespace App\Filament\Dashboard\Resources\Estadisticas;

use App\Filament\Dashboard\Resources\Estadisticas\Pages\CreateEstadistica;
use App\Filament\Dashboard\Resources\Estadisticas\Pages\EditEstadistica;
use App\Filament\Dashboard\Resources\Estadisticas\Pages\ListEstadisticas;
use App\Filament\Dashboard\Resources\Estadisticas\RelationManagers\BlockItemsRelationManager;
use App\Filament\Dashboard\Resources\Estadisticas\Schemas\EstadisticaForm;
use App\Filament\Dashboard\Resources\Estadisticas\Tables\EstadisticasTable;
use App\Models\Block;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class EstadisticaResource extends Resource
{
  protected static ?string $model = Block::class;
  protected static ?string $modelLabel = 'estadística';
  protected static ?string $pluralModelLabel = 'estadísticas';
  protected static string|BackedEnum|null $navigationIcon = 'lucide-chart-line';
  protected static string|UnitEnum|null $navigationGroup = 'Bloques';

  protected static ?string $recordTitleAttribute = 'name';

  public static function form(Schema $schema): Schema
  {
    return EstadisticaForm::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return EstadisticasTable::configure($table);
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
      'index' => ListEstadisticas::route('/'),
      'create' => CreateEstadistica::route('/create'),
      'edit' => EditEstadistica::route('/{record}/edit'),
    ];
  }

  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->whereHas('blockType', fn (Builder $query) =>
        $query->where('slug', 'stats')
      );
  }
}
