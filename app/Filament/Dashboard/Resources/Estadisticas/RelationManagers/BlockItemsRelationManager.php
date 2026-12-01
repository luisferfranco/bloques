<?php

namespace App\Filament\Dashboard\Resources\Estadisticas\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BlockItemsRelationManager extends RelationManager
{
  protected static string $relationship = 'blockItems';

  public function form(Schema $schema): Schema
  {
    return $schema
      ->columns(1)
      ->components([
        Toggle::make('help')
          ->label('Ayuda con los campos')
          ->live()
          ->dehydrated(false),

        TextInput::make('title')
          ->label('Nombre')
          ->required()
          ->helperText(fn ($get) => $get('help')
            ? 'Identificador de la estadística. Este campo es para que identifiques la estadística, no se despliega en el sitio.'
            : null
          )
          ->maxLength(255),
        Section::make('Estadística')
          ->schema([
            TextInput::make('meta.heading')
              ->label('Encabezado')
              ->helperText(fn ($get) => $get('help')
                ? 'Título de la estadística. Este campo se muestra en el sitio. Procura que sea muy corta, máximo 25 caracteres.'
                : null
              )
              ->maxLength(25),
            TextInput::make('meta.stat')
              ->label('Stat')
              ->required()
              ->helperText(fn ($get) => $get('help')
                ? 'Esta es propiamente la estadística, generalmente es un número, pero puede también puede ser una palabra. 10 caracteres máximo.'
                : null
              )
              ->maxLength(10),
            TextInput::make('meta.footer')
              ->label('Pie de estadística')
              ->helperText(fn ($get) => $get('help')
                ? 'Descripción de la estadística. 25 caracteres máximo.'
                : null
              )
              ->maxLength(25),
          ]),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('title')
      ->columns([
        TextColumn::make('title')
          ->label('Nombre')
          ->searchable(),
        TextColumn::make('meta.heading')
          ->label('Encabezado')
          ->searchable(),
        TextColumn::make('description')
          ->label('Descripción')
          ->limit(50)
          ->tooltip(fn ($state) => $state),
        IconColumn::make('icon')
          ->label('Icono'),
        ToggleColumn::make('is_active')
          ->label('Activo'),
        TextColumn::make('created_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')
          ->dateTime()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        //
      ])
      ->headerActions([
        CreateAction::make()
          ->label('Nueva Estadística')
          ->icon('lucide-chart-pie'),
      ])
      ->recordActions([
        EditAction::make(),
        DeleteAction::make(),
      ])
      ->toolbarActions([
      ]);
  }
}
