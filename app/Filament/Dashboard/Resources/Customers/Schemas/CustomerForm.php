<?php

namespace App\Filament\Dashboard\Resources\Customers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('is_company')
                    ->label('Es una compañía')
                    ->live()
                    ->default(false)
                    ->dehydrated(false)
                    ->columnSpanFull(),

                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre completo'),
                        DatePicker::make('birth_date')
                            ->label('Fecha de Cumpleaños')
                            ->helperText('Para notificaciones y promociones personalizadas')
                            ->native(false)
                            ->displayFormat('d/m')
                            ->minDate(now()->startOfYear())
                            ->maxDate(now()->endOfYear()),
                    ])
                    ->visible(fn ($get): bool => ! $get('is_company'))
                    ->columnSpanFull(),
                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Razón Social'),
                        TextInput::make('trade_name')
                            ->label('Nombre Comercial'),
                        TextInput::make('preferred_contact')
                            ->label('Contacto Preferido')
                            ->helperText('Si deseas, indica el nombre de la persona de contacto principal'),
                    ])
                    ->visible(fn ($get): bool => $get('is_company'))
                    ->columnSpanFull(),
                Grid::make()
                    ->columns(3)
                    ->schema([
                        TextInput::make('tax_id')
                            ->label('RFC'),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email(),
                        TextInput::make('phone')
                            ->label('Teléfono')
                            ->tel(),
                    ])
                    ->columnSpanFull(),
                Textarea::make('address')
                    ->label('Dirección')
                    ->columnSpanFull(),
                MarkdownEditor::make('notes')
                    ->label('Notas')
                    ->columnSpanFull(),
                DateTimePicker::make('marketing_consent_at')
                    ->label('Consentimiento de Marketing')
                    ->helperText('Fecha en que el cliente dio su consentimiento para enviarle alertas y promociones de marketing'),
            ]);
    }
}
