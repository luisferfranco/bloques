<?php

namespace App\Filament\Dashboard\Resources\ServiceOrders\Schemas;

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ServiceOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Orden de servicio')
                ->columnSpanFull()
                ->columns(3)
                ->schema([
                    TextInput::make('order_number')
                        ->label('Folio')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Se genera al guardar'),
                    Select::make('customer_id')
                        ->label('Cliente')
                        ->relationship(
                            name: 'customer',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query): Builder => $query
                                ->where('tenant_id', Filament::getTenant()?->getKey())
                                ->orderBy('name'),
                        )
                        ->getOptionLabelFromRecordUsing(fn (Customer $record): string => $record->display_name)
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn (callable $set) => $set('vehicle_id', null)),
                    Select::make('vehicle_id')
                        ->label('Vehículo')
                        ->options(function (callable $get): array {
                            $customerId = $get('customer_id');
                            $tenantId = Filament::getTenant()?->getKey();

                            if (! $customerId || ! $tenantId) {
                                return [];
                            }

                            return Vehicle::query()
                                ->where('tenant_id', $tenantId)
                                ->where('customer_id', $customerId)
                                ->orderBy('make')
                                ->orderBy('model')
                                ->get()
                                ->mapWithKeys(fn (Vehicle $vehicle): array => [
                                    $vehicle->getKey() => trim($vehicle->display_name.' '.($vehicle->license_plate ? "({$vehicle->license_plate})" : '')),
                                ])
                                ->all();
                        })
                        ->searchable()
                        ->preload()
                        ->required()
                        ->disabled(fn (callable $get): bool => blank($get('customer_id'))),
                    Select::make('status')
                        ->label('Estado')
                        ->options(fn (?ServiceOrder $record): array => $record
                            ? collect(ServiceOrder::statusOptions())
                                ->only(array_merge([$record->status], ServiceOrder::statusTransitions()[$record->status] ?? []))
                                ->all()
                            : [ServiceOrder::STATUS_RECEIVED => ServiceOrder::statusOptions()[ServiceOrder::STATUS_RECEIVED]])
                        ->default(ServiceOrder::STATUS_RECEIVED)
                        ->required()
                        ->native(false),
                    Select::make('assigned_to')
                        ->label('Responsable')
                        ->options(function (): array {
                            $tenant = Filament::getTenant();
                            if (! $tenant) {
                                return [];
                            }

                            return $tenant->users()->orderBy('name')->pluck('name', 'users.id')->all();
                        })
                        ->searchable()
                        ->preload()
                        ->nullable(),
                    Hidden::make('opened_by')
                        ->default(fn (): ?int => Filament::auth()->id()),
                    Grid::make()
                        ->columns(4)
                        ->columnSpanFull()
                        ->schema([
                            DateTimePicker::make('opened_at')
                                ->label('Ingreso')
                                ->default(now())
                                ->required()
                                ->seconds(false),
                            DateTimePicker::make('promised_at')
                                ->label('Entrega prometida')
                                ->seconds(false),
                            DateTimePicker::make('completed_at')
                                ->label('Completada')
                                ->seconds(false)
                                ->disabled(),
                            DateTimePicker::make('delivered_at')
                                ->label('Entregada')
                                ->seconds(false)
                                ->disabled(),
                        ]),
                ]),
            Section::make('Detalles del vehículo')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('odometer')
                        ->label('Kilometraje')
                        ->numeric()
                        ->minValue(0),
                    Select::make('fuel_level')
                        ->label('Nivel de combustible')
                        ->options([
                            'empty' => 'Vacío',
                            'quarter' => '1/4',
                            'half' => '1/2',
                            'three_quarters' => '3/4',
                            'full' => 'Lleno',
                        ])
                        ->native(false),
                ]),
            Section::make('Trabajo')
                ->columnSpanFull()
                ->schema([
                    MarkdownEditor::make('customer_complaint')
                        ->label('Motivo / falla reportada')
                        ->required()
                        ->columnSpanFull(),
                    MarkdownEditor::make('diagnosis')
                        ->label('Diagnóstico')
                        ->columnSpanFull(),
                    MarkdownEditor::make('work_performed')
                        ->label('Trabajo realizado')
                        ->columnSpanFull(),
                    MarkdownEditor::make('internal_notes')
                        ->label('Notas internas')
                        ->columnSpanFull(),
                ]),
            Section::make('Conceptos / renglones')
                ->columnSpanFull()
                ->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->label('Renglones')
                        ->defaultItems(0)
                        ->addActionLabel('Agregar renglón')
                        ->columns(4)
                        ->schema([
                            Select::make('type')
                                ->label('Tipo')
                                ->options([
                                    'labor' => 'Mano de obra',
                                    'part' => 'Refacción',
                                    'service' => 'Servicio',
                                    'other' => 'Otro',
                                ])
                                ->required()
                                ->native(false)
                                ->default('service'),
                            TextInput::make('description')
                                ->label('Descripción')
                                ->required()
                                ->columnSpan(2)
                                ->maxLength(255),
                            TextInput::make('quantity')
                                ->label('Cantidad')
                                ->numeric()
                                ->required()
                                ->default(1)
                                ->minValue(0.01),
                            TextInput::make('unit_price')
                                ->label('Precio unitario (centavos)')
                                ->numeric()
                                ->required()
                                ->default(0)
                                ->minValue(0)
                                ->helperText('MXN en centavos'),
                            TextInput::make('discount')
                                ->label('Descuento (centavos)')
                                ->numeric()
                                ->default(0)
                                ->minValue(0),
                            TextInput::make('tax_rate')
                                ->label('IVA %')
                                ->numeric()
                                ->default(16)
                                ->minValue(0)
                                ->maxValue(100),
                        ])
                        ->mutateRelationshipDataBeforeCreateUsing(fn (array $data): array => self::normalizeItemData($data))
                        ->mutateRelationshipDataBeforeSaveUsing(fn (array $data): array => self::normalizeItemData($data))
                        ->columnSpanFull(),
                ]),
            Section::make('Totales')
                ->columnSpanFull()
                ->columns(4)
                ->schema([
                    TextInput::make('subtotal')->label('Subtotal')->numeric()->disabled()->dehydrated(false)->default(0),
                    TextInput::make('discount')->label('Descuento')->numeric()->disabled()->dehydrated(false)->default(0),
                    TextInput::make('tax')->label('Impuesto')->numeric()->disabled()->dehydrated(false)->default(0),
                    TextInput::make('total')->label('Total')->numeric()->disabled()->dehydrated(false)->default(0),
                ])
                ->description('Los totales se calculan en el servidor al guardar.'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeItemData(array $data): array
    {
        $quantity = (float) ($data['quantity'] ?? 0);
        $unitPrice = (int) round((float) ($data['unit_price'] ?? 0));
        $discount = (int) round((float) ($data['discount'] ?? 0));
        $taxRate = (float) ($data['tax_rate'] ?? 0);

        $lineSubtotal = (int) round($quantity * $unitPrice);
        $lineBase = max($lineSubtotal - $discount, 0);
        $tax = (int) round($lineBase * ($taxRate / 100));

        $data['unit_price'] = $unitPrice;
        $data['discount'] = $discount;
        $data['tax_rate'] = $taxRate;
        $data['total'] = $lineBase + $tax;

        return $data;
    }
}
