<?php

namespace App\Filament\Dashboard\Resources\Customers\Pages;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use App\Filament\Dashboard\Resources\Customers\Schemas\VehicleForm;
use App\Models\Customer;
use App\Models\Vehicle;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class CreateCustomerVehicle extends Page
{
    protected static string $resource = CustomerResource::class;

    protected static ?string $title = 'Nuevo vehículo';

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    public Customer $record;

    public function mount(Customer $record): void
    {
        $this->record = $record;

        $this->form->fill([
            'is_active' => true,
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model(Vehicle::class);
    }

    public function form(Schema $schema): Schema
    {
        return VehicleForm::configure($schema);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    EmbeddedSchema::make('form'),
                ])
                    ->id('vehicleForm')
                    ->livewireSubmitHandler('create')
                    ->footer([
                        Actions::make([
                            Action::make('create')
                                ->label('Crear vehículo')
                                ->submit('create'),
                            Action::make('cancel')
                                ->label('Cancelar')
                                ->color('gray')
                                ->url(CustomerResource::getUrl('edit', ['record' => $this->record])),
                        ]),
                    ]),
            ]);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $this->record->vehicles()->create([
            ...$data,
            'tenant_id' => $this->record->tenant_id,
        ]);

        $this->redirect(CustomerResource::getUrl('edit', ['record' => $this->record]));
    }

    public function getBreadcrumb(): string
    {
        return 'Nuevo vehículo';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Nuevo vehículo';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return "Cliente: {$this->record->display_name}";
    }
}
