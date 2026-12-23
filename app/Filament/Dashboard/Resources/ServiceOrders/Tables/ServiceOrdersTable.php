<?php

namespace App\Filament\Dashboard\Resources\ServiceOrders\Tables;

use App\Filament\Dashboard\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\ServiceOrder;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ServiceOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('opened_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Folio')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.display_name')
                    ->label('Cliente')
                    ->state(fn (ServiceOrder $record): string => $record->customer?->display_name ?? '-')
                    ->searchable(query: function (Builder $query, string $search): void {
                        $query->whereHas('customer', function (Builder $q) use ($search): void {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('company_name', 'like', "%{$search}%")
                                ->orWhere('trade_name', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('vehicle.display_name')
                    ->label('Vehículo')
                    ->state(fn (ServiceOrder $record): string => $record->vehicle?->display_name ?? '-')
                    ->description(fn (ServiceOrder $record): ?string => $record->vehicle?->license_plate)
                    ->searchable(query: function (Builder $query, string $search): void {
                        $query->whereHas('vehicle', function (Builder $q) use ($search): void {
                            $q->where('make', 'like', "%{$search}%")
                                ->orWhere('model', 'like', "%{$search}%")
                                ->orWhere('license_plate', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('opened_at')
                    ->label('Ingreso')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('promised_at')
                    ->label('Entrega prometida')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('assignedTo.name')
                    ->label('Responsable')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ServiceOrder::statusOptions()[$state] ?? ($state ?? '-'))
                    ->color(fn (?string $state): string => match ($state) {
                        ServiceOrder::STATUS_RECEIVED => 'gray',
                        ServiceOrder::STATUS_DIAGNOSING, ServiceOrder::STATUS_AWAITING_APPROVAL => 'warning',
                        ServiceOrder::STATUS_APPROVED, ServiceOrder::STATUS_IN_PROGRESS => 'info',
                        ServiceOrder::STATUS_ON_HOLD => 'danger',
                        ServiceOrder::STATUS_COMPLETED => 'success',
                        ServiceOrder::STATUS_DELIVERED => 'primary',
                        ServiceOrder::STATUS_CANCELLED => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('MXN', divideBy: 100)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ServiceOrder::statusOptions()),
                Filter::make('opened_at')
                    ->label('Fecha de ingreso')
                    ->form([
                        DatePicker::make('from')->label('Desde'),
                        DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('opened_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('opened_at', '<=', $date));
                    }),
                Filter::make('promised_at')
                    ->label('Fecha prometida')
                    ->form([
                        DatePicker::make('from')->label('Desde'),
                        DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('promised_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('promised_at', '<=', $date));
                    }),
                SelectFilter::make('assigned_to')
                    ->label('Responsable')
                    ->options(function (): array {
                        $tenant = Filament::getTenant();
                        if (! $tenant) {
                            return [];
                        }

                        return $tenant->users()->orderBy('name')->pluck('name', 'users.id')->all();
                    }),
                SelectFilter::make('customer_id')
                    ->label('Cliente')
                    ->relationship('customer', 'name', fn (Builder $query) => $query->where('tenant_id', Filament::getTenant()?->getKey()))
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->display_name)
                    ->searchable()
                    ->preload(),
                SelectFilter::make('vehicle_id')
                    ->label('Vehículo')
                    ->relationship('vehicle', 'make', fn (Builder $query) => $query->where('tenant_id', Filament::getTenant()?->getKey()))
                    ->getOptionLabelFromRecordUsing(fn ($record) => trim($record->display_name.' '.($record->license_plate ? "({$record->license_plate})" : '')))
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('change_status')
                        ->label('Cambiar estado')
                        ->icon('lucide-refresh-cw')
                        ->color('warning')
                        ->form(function (ServiceOrder $record): array {
                            $options = collect(ServiceOrder::statusTransitions()[$record->status] ?? [])
                                ->mapWithKeys(fn (string $status): array => [$status => ServiceOrder::statusOptions()[$status] ?? $status])
                                ->all();

                            return [
                                Select::make('status')
                                    ->label('Nuevo estado')
                                    ->options($options)
                                    ->required()
                                    ->helperText(empty($options) ? 'No hay transiciones disponibles desde el estado actual.' : null),
                                Textarea::make('note')
                                    ->label('Nota / motivo')
                                    ->rows(3),
                            ];
                        })
                        ->action(function (ServiceOrder $record, array $data): void {
                            $newStatus = $data['status'] ?? null;
                            if (! $newStatus || ! $record->canTransitionTo($newStatus)) {
                                Notification::make()->title('Transición de estado no permitida.')->danger()->send();

                                return;
                            }

                            $updates = ['status' => $newStatus];
                            $now = now();
                            if ($newStatus === ServiceOrder::STATUS_COMPLETED && ! $record->completed_at) {
                                $updates['completed_at'] = $now;
                            }
                            if ($newStatus === ServiceOrder::STATUS_DELIVERED && ! $record->delivered_at) {
                                $updates['delivered_at'] = $now;
                                if (! $record->completed_at) {
                                    $updates['completed_at'] = $now;
                                }
                            }

                            $record->update($updates);

                            $from = ServiceOrder::statusOptions()[$record->getOriginal('status')] ?? $record->getOriginal('status');
                            $to = ServiceOrder::statusOptions()[$newStatus] ?? $newStatus;
                            $noteContent = "Cambio de estado: {$from} → {$to}.";
                            if (filled($data['note'] ?? null)) {
                                $noteContent .= "\n".$data['note'];
                            }

                            $record->notes()->create([
                                'tenant_id' => $record->tenant_id,
                                'customer_id' => $record->customer_id,
                                'user_id' => Filament::auth()->id(),
                                'type' => 'note',
                                'content' => $noteContent,
                            ]);

                            Notification::make()->title('Estado actualizado.')->success()->send();
                        })
                        ->visible(fn (ServiceOrder $record): bool => ! empty(ServiceOrder::statusTransitions()[$record->status] ?? [])),
                    Action::make('add_note')
                        ->label('Registrar nota')
                        ->icon('lucide-sticky-note')
                        ->color('gray')
                        ->form([
                            Select::make('type')
                                ->label('Tipo')
                                ->options([
                                    'note' => 'Nota',
                                    'interaction' => 'Interacción',
                                    'call' => 'Llamada',
                                    'visit' => 'Visita',
                                    'quote' => 'Cotización',
                                    'customer_approval' => 'Aprobación cliente',
                                ])
                                ->default('note')
                                ->required(),
                            Textarea::make('content')
                                ->label('Contenido')
                                ->rows(4)
                                ->required(),
                        ])
                        ->action(function (ServiceOrder $record, array $data): void {
                            $record->notes()->create([
                                'tenant_id' => $record->tenant_id,
                                'customer_id' => $record->customer_id,
                                'user_id' => Filament::auth()->id(),
                                'type' => $data['type'],
                                'content' => $data['content'],
                            ]);

                            Notification::make()->title('Nota registrada.')->success()->send();
                        }),
                    Action::make('print')
                        ->label('Imprimir orden')
                        ->icon('lucide-printer')
                        ->color('gray')
                        ->url(fn (ServiceOrder $record): string => ServiceOrderResource::getUrl('view', ['record' => $record]).'?print=1')
                        ->openUrlInNewTab(),

                ]),
            ], position: RecordActionsPosition::BeforeCells)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function ($records): void {
                            $blocked = 0;
                            $deleted = 0;
                            foreach ($records as $record) {
                                if ($record->status === ServiceOrder::STATUS_DELIVERED || $record->items()->exists()) {
                                    $blocked++;

                                    continue;
                                }
                                $record->delete();
                                $deleted++;
                            }

                            if ($deleted) {
                                Notification::make()->title("{$deleted} orden(es) eliminada(s).")->success()->send();
                            }
                            if ($blocked) {
                                Notification::make()->title("{$blocked} orden(es) no se eliminaron por historial/entrega. Cancélalas en su lugar.")->warning()->send();
                            }
                        }),
                ]),
            ]);
    }
}
