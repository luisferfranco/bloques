<?php

namespace App\Filament\Dashboard\Resources\Customers\Pages;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use App\Filament\Dashboard\Resources\Customers\Schemas\VehicleForm;
use App\Models\Customer;
use App\Models\Vehicle;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class EditCustomerVehicle extends Page
{
    protected static string $resource = CustomerResource::class;

    protected static ?string $title = 'Editar vehículo';

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    public Customer $record;

    public Vehicle $vehicle;

    public function mount(Customer $record, Vehicle $vehicle): void
    {
        $this->record = $record;
        $this->vehicle = $record->vehicles()->whereKey($vehicle->getKey())->firstOrFail();

        $this->form->fill($this->vehicle->attributesToArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model($this->vehicle);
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
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Guardar cambios')
                                ->submit('save'),
                            Action::make('cancel')
                                ->label('Cancelar')
                                ->color('gray')
                                ->url(CustomerResource::getUrl('edit', ['record' => $this->record])),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->vehicle->update([
            ...$data,
            'tenant_id' => $this->record->tenant_id,
            'customer_id' => $this->record->getKey(),
        ]);

        $this->redirect(CustomerResource::getUrl('edit', ['record' => $this->record]));
    }

    public function getBreadcrumb(): string
    {
        return 'Editar vehículo';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Editar vehículo';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return "Cliente: {$this->record->display_name}";
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->record($this->vehicle)
                ->successRedirectUrl(CustomerResource::getUrl('edit', ['record' => $this->record])),
        ];
    }
}
