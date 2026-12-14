<?php

namespace App\Filament\Dashboard\Resources\WorkshopTeams\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Components\Grid;

class BlockItemsRelationManager extends RelationManager
{
  protected static string $relationship = 'blockItems';

  public function form(Schema $schema): Schema
  {
    return $schema
      ->components([
        Grid::make()
          ->columns(1)
          ->components([
            TextInput::make('title')
              ->label('Nombre')
              ->required()
              ->maxLength(255),
            TextInput::make('meta.puesto')
              ->label('Puesto'),
            TagsInput::make('meta.especialidades')
              ->trim()
              ->label('Especialidades'),
          ]),

        FileUpload::make('image')
          ->label('Imagen')
          ->disk('public')
          ->visibility('public'),
        MarkdownEditor::make('description')
          ->label('Descripción')
          ->helperText('Soporta Markdown')
          ->required()
          ->maxLength(800)
          ->columnSpanFull(),
      ]);
  }

  public function table(Table $table): Table
  {
    return $table
      ->recordTitleAttribute('title')
      ->reorderable('sort_order')
      ->columns([
        ImageColumn::make('image')
          ->label('Imagen')
          ->disk('public')
          ->visibility('public'),
        TextColumn::make('title')
          ->label('Título')
          ->searchable(),
        TextColumn::make('description')
          ->label('Descripción')
          ->limit(50)
          ->searchable(),
        ToggleColumn::make('is_active')
          ->label('Activo'),
      ])
      ->filters([
        //
      ])
      ->headerActions([
        CreateAction::make(),
        AssociateAction::make(),
      ])
      ->recordActions([
        EditAction::make(),
        DissociateAction::make(),
        DeleteAction::make(),
      ])
      ->toolbarActions([
        BulkActionGroup::make([
          DissociateBulkAction::make(),
          DeleteBulkAction::make(),
        ]),
      ]);
  }
}
