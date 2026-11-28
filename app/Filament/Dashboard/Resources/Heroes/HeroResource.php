<?php

namespace App\Filament\Dashboard\Resources\Heroes;

use App\Filament\Dashboard\Resources\Heroes\Pages\CreateHero;
use App\Filament\Dashboard\Resources\Heroes\Pages\EditHero;
use App\Filament\Dashboard\Resources\Heroes\Pages\ListHeroes;
use App\Filament\Dashboard\Resources\Heroes\Schemas\HeroForm;
use App\Filament\Dashboard\Resources\Heroes\Tables\HeroesTable;
use App\Models\Block;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class HeroResource extends Resource
{
  protected static ?string $model = Block::class;
  protected static string|BackedEnum|null $navigationIcon = 'lucide-rocket';
  protected static ?string $modelLabel = 'hero';
  protected static ?string $pluralModelLabel = 'heroes';
  protected static ?string $recordTitleAttribute = 'name';
  protected static string | UnitEnum | null $navigationGroup = 'Bloques';
  protected static ?int $navigationSort = 1;

  public static function form(Schema $schema): Schema
  {
    return HeroForm::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return HeroesTable::configure($table);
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
      'index' => ListHeroes::route('/'),
      'create' => CreateHero::route('/create'),
      'edit' => EditHero::route('/{record}/edit'),
    ];
  }

  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->whereHas('blockType', fn (Builder $query) =>
        $query->where('slug', 'hero')
      );
  }
}
