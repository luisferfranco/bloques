<?php

namespace App\Filament\Resources\Offers\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class OfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('pretitle')
                    ->label('Pretitle'),
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                MarkdownEditor::make('description')
                    ->label('Descripción')
                    ->columnSpanFull(),
                TextInput::make('badge')
                    ->label('Etiqueta'),
                Select::make('billing_type')
                    ->label('Tipo de Facturación')
                    ->options([
                        'one-time' => 'Pago Único',
                        'subscription' => 'Suscripción',
                    ]),
                Grid::make()
                    ->columns(3)
                    ->schema([
                        TextInput::make('monthly_price')
                            ->label('Precio Mensual')
                            ->numeric()
                            ->prefix('$'),
                        TextInput::make('yearly_price')
                            ->label('Precio Anual')
                            ->numeric()
                            ->prefix('$'),
                        TextInput::make('one_time_price')
                            ->label('Pago Único')
                            ->numeric()
                            ->prefix('$'),
                    ])
                    ->columnSpanFull(),
                Grid::make()
                    ->columns(3)
                    ->schema([
                        TextInput::make('cta_text')
                            ->label('Texto del botón CTA'),
                        TextInput::make('cta_url')
                            ->label('URL del botón CTA')
                            ->url(),
                        TextInput::make('cta_icon')
                            ->label('Icono del botón CTA'),
                    ])
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->label('Destacado'),
                Toggle::make('is_active')
                    ->label('Activo'),
            ]);
    }
}
