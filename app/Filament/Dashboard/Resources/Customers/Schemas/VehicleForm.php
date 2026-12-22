<?php

namespace App\Filament\Dashboard\Resources\Customers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del vehículo')
                    ->columns(3)
                    ->schema([
                        TextInput::make('make')
                            ->label('Marca')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('model')
                            ->label('Modelo')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('version')
                            ->label('Versión')
                            ->maxLength(255),
                        TextInput::make('year')
                            ->label('Año')
                            ->numeric()
                            ->integer()
                            ->minValue(1900)
                            ->maxValue((int) date('Y') + 1),
                        TextInput::make('color')
                            ->label('Color')
                            ->maxLength(255),
                        TextInput::make('license_plate')
                            ->label('Placa')
                            ->maxLength(255),
                    ]),

                Section::make('Detalles técnicos')
                    ->columns(3)
                    ->schema([
                        TextInput::make('vin')
                            ->label('VIN / Serie')
                            ->maxLength(255),
                        TextInput::make('fuel_type')
                            ->label('Combustible')
                            ->maxLength(255),
                        TextInput::make('transmission')
                            ->label('Transmisión')
                            ->maxLength(255),
                        Select::make('hologram')
                            ->label('Holograma (Hoy No Circula)')
                            ->options([
                                'exempt' => 'Exento',
                                '00' => '00',
                                '0' => '0',
                                '1' => '1',
                                '2' => '2',
                            ])
                            ->native(false)
                            ->helperText('Se usa junto con la placa para notificaciones del programa Hoy No Circula.'),
                    ]),

                Section::make('Notas y estado')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notas')
                            ->rows(4)
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Vehículo activo')
                            ->default(true)
                            ->inline(false),
                    ]),
            ]);
    }
}
