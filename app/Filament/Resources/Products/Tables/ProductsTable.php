<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProductsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('slug')
          ->searchable(),
        TextColumn::make('name')
          ->label('Nombre')
          ->searchable(),
        TextColumn::make('billing_type')
          ->label('Tipo de facturación')
          ->searchable(),
        TextColumn::make('monthly_price')
          ->label('Precio mensual')
          ->money()
          ->sortable(),
        TextColumn::make('yearly_price')
          ->label('Precio anual')
          ->money()
          ->sortable(),
        TextColumn::make('one_time_price')
          ->label('Precio único')
          ->money()
          ->sortable(),
        TextColumn::make('trial_days')
          ->label('Días de prueba')
          ->numeric()
          ->sortable(),
        ToggleColumn::make('is_featured')
          ->label('Destacado'),
        ToggleColumn::make('is_active')
          ->label('Activo'),
        TextColumn::make('sort_order')
          ->label('Orden')
          ->numeric()
          ->sortable(),
        TextColumn::make('created_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        //
      ])
      ->recordActions([
        EditAction::make(),
      ])
      ->toolbarActions([
        BulkActionGroup::make([
          DeleteBulkAction::make(),
        ]),
      ]);
  }
}
