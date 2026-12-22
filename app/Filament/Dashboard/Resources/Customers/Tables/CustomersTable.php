<?php

namespace App\Filament\Dashboard\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_name')
                    ->label('Cliente')
                    ->state(fn ($record): string => $record->display_name)
                    ->searchable(query: function ($query, string $search) {
                        $query->where(function ($query) use ($search) {
                            $query
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('company_name', 'like', "%{$search}%")
                                ->orWhere('trade_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhere('tax_id', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function ($query, string $direction) {
                        $query->orderByRaw("COALESCE(NULLIF(name, ''), NULLIF(trade_name, ''), NULLIF(company_name, '')) {$direction}");
                    })
                    ->description(fn ($record): ?string => $record->isCompany() ? $record->company_name : null),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'company' => 'Empresa',
                        'individual' => 'Persona',
                        default => 'Sin definir',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'company' => 'info',
                        'individual' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('preferred_contact')
                    ->label('Contacto principal')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('email')
                    ->label('Correo')
                    ->placeholder('—')
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->placeholder('—')
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('interaction_notes_count')
                    ->label('Notas')
                    ->counts('interactionNotes')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('contacts_count')
                    ->label('Contactos')
                    ->counts('contacts')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('vehicles_count')
                    ->label('Vehículos')
                    ->counts('vehicles')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('marketing_consent_at')
                    ->label('Consentimiento')
                    ->dateTime('d/m/Y')
                    ->placeholder('Sin consentimiento')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'individual' => 'Persona',
                        'company' => 'Empresa',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('Activo'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
