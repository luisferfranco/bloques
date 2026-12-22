<?php

namespace App\Filament\Dashboard\Resources\Customers\RelationManagers;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use App\Filament\Dashboard\Resources\Customers\Schemas\VehicleForm;
use App\Filament\Dashboard\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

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
                TextColumn::make('service_orders_count')
                    ->label('Órdenes')
                    ->counts('serviceOrders')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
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
                Action::make('create_service_order')
                    ->label('Crear orden')
                    ->icon('lucide-clipboard-plus')
                    ->color('primary')
                    ->form([
                        Select::make('status')
                            ->label('Estado')
                            ->options(ServiceOrder::statusOptions())
                            ->default(ServiceOrder::STATUS_RECEIVED)
                            ->required(),
                        DateTimePicker::make('opened_at')->label('Ingreso')->default(now())->required()->seconds(false),
                        DateTimePicker::make('promised_at')->label('Entrega prometida')->seconds(false),
                        Select::make('assigned_to')
                            ->label('Responsable')
                            ->options(fn () => Filament::getTenant()?->users()->orderBy('name')->pluck('name', 'users.id')->all() ?? [])
                            ->searchable()
                            ->preload(),
                        Textarea::make('customer_complaint')->label('Motivo / falla reportada')->required()->rows(3),
                    ])
                    ->action(function (Vehicle $record, array $data): void {
                        $tenantId = Filament::getTenant()?->getKey();
                        $owner = $this->getOwnerRecord();
                        if ((int) $record->tenant_id !== (int) $tenantId || (int) $record->customer_id !== (int) $owner->getKey()) {
                            Notification::make()->title('El vehículo no pertenece al cliente/tenant actual.')->danger()->send();

                            return;
                        }

                        $order = ServiceOrder::query()->create([
                            'tenant_id' => $tenantId,
                            'customer_id' => $owner->getKey(),
                            'vehicle_id' => $record->getKey(),
                            'order_number' => 'TEMP-'.uniqid(),
                            'status' => $data['status'],
                            'opened_by' => Filament::auth()->id(),
                            'assigned_to' => $data['assigned_to'] ?? null,
                            'opened_at' => $data['opened_at'],
                            'promised_at' => $data['promised_at'] ?? null,
                            'customer_complaint' => $data['customer_complaint'],
                            'subtotal' => 0,
                            'discount' => 0,
                            'tax' => 0,
                            'total' => 0,
                        ]);

                        $order->forceFill(['order_number' => ServiceOrder::generateOrderNumber($order->getKey())])->saveQuietly();

                        Notification::make()
                            ->title('Orden de servicio creada.')
                            ->success()
                            ->actions([
                                \Filament\Notifications\Actions\Action::make('open')
                                    ->label('Abrir orden')
                                    ->url(ServiceOrderResource::getUrl('edit', ['record' => $order])),
                            ])
                            ->send();
                    }),
                Action::make('view_orders')
                    ->label('Ver órdenes')
                    ->icon('lucide-list')
                    ->color('gray')
                    ->modalHeading(fn (Vehicle $record): string => "Órdenes de servicio - {$record->display_name}")
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar')
                    ->form(fn (Vehicle $record): array => [
                        Placeholder::make('orders')
                            ->label('')
                            ->content(function () use ($record) {
                                $orders = $record->serviceOrders()->limit(15)->get();
                                if ($orders->isEmpty()) {
                                    return 'No hay órdenes de servicio registradas para este vehículo.';
                                }

                                $lines = $orders->map(function (ServiceOrder $order): string {
                                    $status = e(ServiceOrder::statusOptions()[$order->status] ?? $order->status);
                                    $folio = e($order->order_number);
                                    $date = e(optional($order->opened_at)->format('d/m/Y H:i'));
                                    $total = number_format(($order->total ?? 0) / 100, 2);

                                    return "<div style='padding:4px 0;border-bottom:1px solid #e5e7eb'><strong>{$folio}</strong> · {$date} · {$status} · $ {$total}</div>";
                                })->implode('');

                                return new HtmlString("<div>{$lines}</div>");
                            }),
                    ]),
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
