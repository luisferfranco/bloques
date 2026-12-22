<?php

namespace App\Filament\Dashboard\Resources\Customers\RelationManagers;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use App\Filament\Dashboard\Resources\Customers\Schemas\VehicleForm;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class VehiclesRelationManager extends RelationManager
{
    protected static string $relationship = 'vehicles';

    protected static ?string $title = 'Vehículos';

    protected static ?string $modelLabel = 'vehículo';

    protected static ?string $pluralModelLabel = 'vehículos';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-car';

    public function form(Schema $schema): Schema
    {
        return VehicleForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('make')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('display_name')
                    ->label('Vehículo')
                    ->state(fn (Vehicle $record): string => $record->display_name)
                    ->searchable(query: function ($query, string $search): void {
                        $query->where(function ($query) use ($search): void {
                            $query
                                ->where('make', 'like', "%{$search}%")
                                ->orWhere('model', 'like', "%{$search}%")
                                ->orWhere('version', 'like', "%{$search}%")
                                ->orWhere('license_plate', 'like', "%{$search}%")
                                ->orWhere('vin', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('license_plate')
                    ->label('Placa')
                    ->placeholder('—')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('hologram')
                    ->label('Holograma')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'exempt' => 'Exento',
                        null, '' => 'Sin dato',
                        default => $state,
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'exempt', '00', '0' => 'success',
                        '1' => 'warning',
                        '2' => 'danger',
                        default => 'gray',
                    })
                    ->placeholder('Sin dato'),
                TextColumn::make('year')
                    ->label('Año')
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('color')
                    ->label('Color')
                    ->placeholder('—')
                    ->toggleable(),
                ToggleColumn::make('is_active')
                    ->label('Activo'),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Activo'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nuevo vehículo')
                    ->icon('lucide-plus')
                    ->url(fn (): string => CustomerResource::getUrl('create-vehicle', [
                        'record' => $this->getOwnerRecord(),
                    ])),
            ])
            ->recordActions([
                EditAction::make()
                    ->url(fn (Vehicle $record): string => CustomerResource::getUrl('edit-vehicle', [
                        'record' => $this->getOwnerRecord(),
                        'vehicle' => $record,
                    ])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
