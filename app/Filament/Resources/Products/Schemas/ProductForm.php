<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProductForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        TextInput::make('name')
          ->label('Nombre')
          ->required(),
        TextInput::make('slug')
          ->label('Slug')
          ->required(),
        TextInput::make('pretitle')
          ->label('Pre-título'),
        MarkdownEditor::make('description')
          ->label('Descripción')
          ->columnSpanFull(),
        Select::make('billing_type')
          ->label('Tipo de facturación')
          ->live()
          ->options([
            null            => 'Free',
            'subscription'  => 'Subscripción',
            'one_time'      => 'Pago único',
          ]),
        TextInput::make('trial_days')
          ->numeric()
          ->label('Días de prueba')
          ->default(14),
        Grid::make()
          ->columns(3)
          ->schema([
          TextInput::make('monthly_price')
            ->label('Precio mensual')
            ->numeric()
            ->prefix('$'),
          TextInput::make('yearly_price')
            ->label('Precio anual')
            ->numeric()
            ->prefix('$'),
          TextInput::make('one_time_price')
            ->label('Precio único')
            ->numeric()
            ->prefix('$'),
          ])
          ->columnSpanFull(),
        Grid::make()
          ->columns(2)
          ->schema([
            Toggle::make('is_featured')
              ->label('Destacado')
              ->required(),
            Toggle::make('is_active')
              ->label('Activo')
              ->default(true)
              ->required(),
          ])
          ->columnSpanFull(),
        TextInput::make('button_text')
          ->label('Texto del botón'),
        TextInput::make('button_url')
          ->label('URL del botón'),
      ]);
  }
}
