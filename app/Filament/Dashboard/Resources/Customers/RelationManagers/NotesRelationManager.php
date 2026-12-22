<?php

namespace App\Filament\Dashboard\Resources\Customers\RelationManagers;

use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'interactionNotes';

    protected static ?string $title = 'Notas e interacciones';

    protected static ?string $modelLabel = 'nota';

    protected static ?string $pluralModelLabel = 'notas';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-sticky-note';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Tipo')
                    ->options([
                        'call' => 'Llamada',
                        'quote' => 'Cotización',
                        'visit' => 'Visita',
                        'interaction' => 'Interacción',
                        'note' => 'Nota',
                        'customer_approval' => 'Aprobación cliente',
                    ])
                    ->native(false)
                    ->default('interaction')
                    ->required(),
                Textarea::make('content')
                    ->label('Contenido')
                    ->rows(5)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('content')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'call' => 'Llamada',
                        'quote' => 'Cotización',
                        'visit' => 'Visita',
                        'interaction' => 'Interacción',
                        'note' => 'Nota',
                        'customer_approval' => 'Aprobación cliente',
                        default => 'Otro',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'call' => 'info',
                        'quote' => 'warning',
                        'visit' => 'success',
                        'customer_approval' => 'primary',
                        default => 'gray',
                    }),
                TextColumn::make('content')
                    ->label('Nota')
                    ->limit(80)
                    ->tooltip(fn (?string $state): ?string => $state),
                TextColumn::make('serviceOrder.order_number')
                    ->label('Orden')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('user.name')
                    ->label('Registrada por')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'call' => 'Llamada',
                        'quote' => 'Cotización',
                        'visit' => 'Visita',
                        'interaction' => 'Interacción',
                        'note' => 'Nota',
                        'customer_approval' => 'Aprobación cliente',
                    ]),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nueva nota')
                    ->icon('lucide-plus')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['tenant_id'] = Filament::getTenant()->getKey();
                        $data['user_id'] = Filament::auth()->id();

                        return $data;
                    })
                    ->createAnother(false),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
