<?php

namespace App\Filament\Dashboard\Widgets;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use App\Models\CustomerNote;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentCustomerNotesWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $tenantId = Filament::getTenant()?->getKey();

        return $table
            ->heading('Últimas interacciones con clientes')
            ->query(
                CustomerNote::query()
                    ->with(['customer', 'user'])
                    ->when($tenantId, fn (Builder $query) => $query->where('tenant_id', $tenantId))
                    ->latest()
                    ->limit(10),
            )
            ->columns([
                TextColumn::make('customer.display_name')
                    ->label('Cliente')
                    ->state(fn (CustomerNote $record): string => $record->customer->display_name)
                    ->url(fn (CustomerNote $record): ?string => $record->customer
                        ? CustomerResource::getUrl('edit', ['record' => $record->customer])
                        : null)
                    ->limit(30),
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
                    }),
                TextColumn::make('content')
                    ->label('Nota')
                    ->limit(80)
                    ->tooltip(fn (?string $state): ?string => $state),
                TextColumn::make('user.name')
                    ->label('Registrada por')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
