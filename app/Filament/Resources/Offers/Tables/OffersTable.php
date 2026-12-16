<?php

namespace App\Filament\Resources\Offers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class OffersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),
                TextColumn::make('billing_type')
                    ->label('Facturación')
                    ->searchable(),
                TextColumn::make('monthly_price')
                    ->label('Precio Mensual')
                    ->money()
                    ->sortable(),
                TextColumn::make('yearly_price')
                    ->label('Precio Anual')
                    ->money()
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Activo'),
                ToggleColumn::make('is_featured')
                    ->label('Destacado'),
                ToggleColumn::make('show_on_homepage')
                    ->label('Mostrar'),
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
