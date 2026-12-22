<?php

namespace App\Filament\Dashboard\Resources\ServiceOrders;

use App\Filament\Dashboard\Resources\ServiceOrders\Pages\CreateServiceOrder;
use App\Filament\Dashboard\Resources\ServiceOrders\Pages\EditServiceOrder;
use App\Filament\Dashboard\Resources\ServiceOrders\Pages\ListServiceOrders;
use App\Filament\Dashboard\Resources\ServiceOrders\Pages\ViewServiceOrder;
use App\Filament\Dashboard\Resources\ServiceOrders\Schemas\ServiceOrderForm;
use App\Filament\Dashboard\Resources\ServiceOrders\Tables\ServiceOrdersTable;
use App\Models\ServiceOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ServiceOrderResource extends Resource
{
    protected static ?string $model = ServiceOrder::class;

    protected static bool $isScopedToTenant = true;

    protected static ?string $modelLabel = 'orden de servicio';

    protected static ?string $pluralModelLabel = 'órdenes de servicio';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-clipboard-list';

    protected static string|UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function form(Schema $schema): Schema
    {
        return ServiceOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiceOrdersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServiceOrders::route('/'),
            'create' => CreateServiceOrder::route('/create'),
            'view' => ViewServiceOrder::route('/{record}'),
            'edit' => EditServiceOrder::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['customer', 'vehicle', 'assignedTo']);
    }
}
