<?php

namespace App\Filament\Dashboard\Resources\Customers\RelationManagers;

use App\Filament\Dashboard\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class ServiceOrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'serviceOrders';

    protected static ?string $title = 'Órdenes de servicio';

    protected static ?string $modelLabel = 'orden de servicio';

    protected static ?string $pluralModelLabel = 'órdenes de servicio';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('order_number')->label('Folio')->disabled()->dehydrated(false)->placeholder('Se genera al guardar'),
            Select::make('vehicle_id')
                ->label('Vehículo')
                ->options(function (): array {
                    $owner = $this->getOwnerRecord();

                    return Vehicle::query()
                        ->where('tenant_id', $owner->tenant_id)
                        ->where('customer_id', $owner->getKey())
                        ->orderBy('make')->orderBy('model')
                        ->get()
                        ->mapWithKeys(fn (Vehicle $v) => [$v->getKey() => trim($v->display_name.' '.($v->license_plate ? "({$v->license_plate})" : ''))])
                        ->all();
                })
                ->required()
                ->searchable()
                ->preload(),
            Select::make('status')
                ->label('Estado')
                ->options(ServiceOrder::statusOptions())
                ->default(ServiceOrder::STATUS_RECEIVED)
                ->required(),
            Select::make('assigned_to')
                ->label('Responsable')
                ->options(fn () => Filament::getTenant()?->users()->orderBy('name')->pluck('name', 'users.id')->all() ?? [])
                ->searchable()
                ->preload(),
            DateTimePicker::make('opened_at')->label('Ingreso')->default(now())->required()->seconds(false),
            DateTimePicker::make('promised_at')->label('Entrega prometida')->seconds(false),
            TextInput::make('odometer')->label('Kilometraje')->numeric()->minValue(0),
            Select::make('fuel_level')->label('Combustible')->options([
                'empty' => 'Vacío', 'quarter' => '1/4', 'half' => '1/2', 'three_quarters' => '3/4', 'full' => 'Lleno',
            ])->native(false),
            Textarea::make('customer_complaint')->label('Motivo / falla reportada')->required()->rows(3)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('order_number')
            ->defaultSort('opened_at', 'desc')
            ->columns([
                TextColumn::make('order_number')->label('Folio')->searchable()->sortable(),
                TextColumn::make('vehicle.display_name')
                    ->label('Vehículo')
                    ->state(fn (ServiceOrder $record): string => $record->vehicle?->display_name ?? '-')
                    ->description(fn (ServiceOrder $record): ?string => $record->vehicle?->license_plate),
                TextColumn::make('opened_at')->label('Ingreso')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('promised_at')->label('Entrega prometida')->dateTime('d/m/Y H:i')->placeholder('-'),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ServiceOrder::statusOptions()[$state] ?? ($state ?? '-')),
                TextColumn::make('total')->label('Total')->money('MXN', divideBy: 100)->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nueva orden')
                    ->mutateFormDataUsing(function (array $data): array {
                        $owner = $this->getOwnerRecord();
                        $tenantId = Filament::getTenant()?->getKey();
                        $vehicle = Vehicle::query()
                            ->whereKey($data['vehicle_id'] ?? null)
                            ->where('tenant_id', $tenantId)
                            ->where('customer_id', $owner->getKey())
                            ->first();

                        if (! $vehicle) {
                            throw ValidationException::withMessages([
                                'vehicle_id' => 'El vehículo seleccionado no pertenece al cliente/tenant actual.',
                            ]);
                        }

                        $data['tenant_id'] = $tenantId;
                        $data['customer_id'] = $owner->getKey();
                        $data['opened_by'] = Filament::auth()->id();
                        $data['order_number'] = 'TEMP-'.uniqid();
                        $data['subtotal'] = 0;
                        $data['discount'] = 0;
                        $data['tax'] = 0;
                        $data['total'] = 0;

                        return $data;
                    })
                    ->after(function (ServiceOrder $record): void {
                        $record->forceFill(['order_number' => ServiceOrder::generateOrderNumber($record->getKey())])->saveQuietly();
                    }),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Abrir')
                    ->icon('lucide-eye')
                    ->url(fn (ServiceOrder $record): string => ServiceOrderResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make()
                    ->before(function (ServiceOrder $record): void {
                        if ($record->status === ServiceOrder::STATUS_DELIVERED || $record->items()->exists()) {
                            Notification::make()->title('No se puede eliminar una orden entregada o con trabajos registrados.')->danger()->send();
                            // halt() is not available in this context; throw to stop
                            throw new \RuntimeException('No se puede eliminar una orden entregada o con trabajos registrados.');
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}
