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
        MarkdownEditor::make('description')
          ->label('Descripción')
          ->columnSpanFull(),
        Grid::make()
          ->columns(3)
          ->schema([
            TextInput::make('trial_days')
              ->numeric()
              ->label('Días de prueba')
              ->default(14),
            Select::make('billing_type')
              ->label('Tipo de facturación')
              ->live()
              ->options([
                null        => 'Free',
                'monthly'   => 'Mensual',
                'yearly'    => 'Anual',
                'one_time'  => 'Pago único',
              ]),
          TextInput::make('monthly_price')
            ->label('Precio mensual')
            ->visible(fn ($get) => $get('billing_type') === 'monthly')
            ->numeric()
            ->prefix('$'),
          TextInput::make('yearly_price')
            ->label('Precio anual')
            ->visible(fn ($get) => $get('billing_type') === 'yearly')
            ->numeric()
            ->prefix('$'),
          TextInput::make('one_time_price')
            ->label('Precio único')
            ->visible(fn ($get) => $get('billing_type') === 'one_time')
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
      ]);
  }
}
