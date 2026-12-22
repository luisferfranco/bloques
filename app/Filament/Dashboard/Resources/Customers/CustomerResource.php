<?php

namespace App\Filament\Dashboard\Resources\Customers;

use App\Filament\Dashboard\Resources\Customers\Pages\CreateCustomer;
use App\Filament\Dashboard\Resources\Customers\Pages\CreateCustomerVehicle;
use App\Filament\Dashboard\Resources\Customers\Pages\EditCustomer;
use App\Filament\Dashboard\Resources\Customers\Pages\EditCustomerVehicle;
use App\Filament\Dashboard\Resources\Customers\Pages\ListCustomers;
use App\Filament\Dashboard\Resources\Customers\RelationManagers\ContactsRelationManager;
use App\Filament\Dashboard\Resources\Customers\RelationManagers\NotesRelationManager;
use App\Filament\Dashboard\Resources\Customers\RelationManagers\ServiceOrdersRelationManager;
use App\Filament\Dashboard\Resources\Customers\RelationManagers\VehiclesRelationManager;
use App\Filament\Dashboard\Resources\Customers\Schemas\CustomerForm;
use App\Filament\Dashboard\Resources\Customers\Tables\CustomersTable;
use App\Models\Customer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static bool $isScopedToTenant = true;

    protected static ?string $modelLabel = 'cliente';

    protected static ?string $pluralModelLabel = 'clientes';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-book-user';

    protected static string|UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'display_name';

    public static function form(Schema $schema): Schema
    {
        return CustomerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            VehiclesRelationManager::class,
            ServiceOrdersRelationManager::class,
            ContactsRelationManager::class,
            NotesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomers::route('/'),
            'create' => CreateCustomer::route('/create'),
            'edit' => EditCustomer::route('/{record}/edit'),
            'create-vehicle' => CreateCustomerVehicle::route('/{record}/vehicles/create'),
            'edit-vehicle' => EditCustomerVehicle::route('/{record}/vehicles/{vehicle}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
