<?php

namespace App\Filament\Resources\Tenants\Tables;

use App\Models\Tenant;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable(),
                ToggleColumn::make('is_active'),
                IconColumn::make('is_published')
                    ->boolean(),
                TextColumn::make('has_active_subscription')
                    ->label('Subscription')
                    ->badge()
                    ->state(fn (Tenant $record): string => $record->hasActiveSubscription()
                        ? 'Activa'
                        : 'Sin Suscripción'
                    )
                    ->color(fn (Tenant $record): string => $record->hasActiveSubscription()
                        ? 'success'
                        : 'danger'
                    ),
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
