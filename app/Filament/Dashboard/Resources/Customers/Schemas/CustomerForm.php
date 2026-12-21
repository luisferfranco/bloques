<?php

namespace App\Filament\Dashboard\Resources\Customers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Tipo de cliente')
                    ->description('Define si el cliente es una persona física o una empresa.')
                    ->schema([
                        Toggle::make('is_company')
                            ->label('Es una empresa')
                            ->live()
                            ->default(fn (?object $record): bool => $record?->type === 'company')
                            ->afterStateHydrated(function (Toggle $component, $state, $record): void {
                                $component->state($record?->type === 'company');
                            })
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ]),

                Section::make('Información del cliente')
                    ->schema([
                        Grid::make()
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nombre completo')
                                    ->required(fn (callable $get): bool => ! $get('is_company'))
                                    ->maxLength(255),
                                DatePicker::make('birth_date')
                                    ->label('Fecha de cumpleaños')
                                    ->helperText('Para notificaciones y promociones personalizadas')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),
                            ])
                            ->visible(fn (callable $get): bool => ! $get('is_company'))
                            ->dehydratedWhenHidden(false)
                            ->columnSpanFull(),

                        Grid::make()
                            ->columns(3)
                            ->schema([
                                TextInput::make('company_name')
                                    ->label('Razón social')
                                    ->required(fn (callable $get): bool => (bool) $get('is_company'))
                                    ->maxLength(255),
                                TextInput::make('trade_name')
                                    ->label('Nombre comercial')
                                    ->required(fn (callable $get): bool => (bool) $get('is_company'))
                                    ->maxLength(255),
                                TextInput::make('preferred_contact')
                                    ->label('Contacto preferido')
                                    ->helperText('Nombre de la persona de contacto principal')
                                    ->required(fn (callable $get): bool => (bool) $get('is_company'))
                                    ->maxLength(255),
                            ])
                            ->visible(fn (callable $get): bool => (bool) $get('is_company'))
                            ->dehydratedWhenHidden(false)
                            ->columnSpanFull(),
                    ]),

                Section::make('Datos de contacto')
                    ->columns(3)
                    ->schema([
                        TextInput::make('tax_id')
                            ->label('RFC / Tax ID')
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Teléfono')
                            ->tel()
                            ->maxLength(255),
                    ]),

                Section::make('Dirección')
                    ->schema([
                        KeyValue::make('address')
                            ->label('Dirección')
                            ->keyLabel('Campo')
                            ->valueLabel('Valor')
                            ->addActionLabel('Agregar campo')
                            ->reorderable()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Section::make('Notas y marketing')
                    ->schema([
                        MarkdownEditor::make('notes')
                            ->label('Notas internas')
                            ->columnSpanFull(),
                        Grid::make()
                            ->columns(2)
                            ->schema([
                                DateTimePicker::make('marketing_consent_at')
                                    ->label('Consentimiento de marketing')
                                    ->helperText('Fecha en que el cliente dio su consentimiento para recibir promociones'),
                                Toggle::make('is_active')
                                    ->label('Cliente activo')
                                    ->default(true)
                                    ->inline(false)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
