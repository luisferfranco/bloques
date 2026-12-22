<?php

namespace App\Filament\Dashboard\Resources\ServiceOrders\Pages;

use App\Filament\Dashboard\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateServiceOrder extends CreateRecord
{
    protected static string $resource = ServiceOrderResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenantId = Filament::getTenant()?->getKey();
        $customerId = $data['customer_id'] ?? null;
        $vehicleId = $data['vehicle_id'] ?? null;

        $vehicle = Vehicle::query()
            ->whereKey($vehicleId)
            ->where('tenant_id', $tenantId)
            ->where('customer_id', $customerId)
            ->first();

        if (! $vehicle) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'El vehículo seleccionado no pertenece al cliente/tenant actual.',
            ]);
        }

        $data['tenant_id'] = $tenantId;
        $data['opened_by'] = $data['opened_by'] ?? Filament::auth()->id();
        $data['status'] = $data['status'] ?? ServiceOrder::STATUS_RECEIVED;
        $data['order_number'] = 'TEMP-'.uniqid();
        $data['subtotal'] = 0;
        $data['discount'] = 0;
        $data['tax'] = 0;
        $data['total'] = 0;

        // date consistency: completed/delivered must be after approved/opened/promised as applicable
        if (! empty($data['completed_at']) && ! in_array($data['status'], [ServiceOrder::STATUS_COMPLETED, ServiceOrder::STATUS_DELIVERED], true)) {
            $data['completed_at'] = null;
        }
        if (! empty($data['delivered_at']) && $data['status'] !== ServiceOrder::STATUS_DELIVERED) {
            $data['delivered_at'] = null;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var ServiceOrder $record */
        $record = $this->record;
        $record->forceFill([
            'order_number' => ServiceOrder::generateOrderNumber($record->getKey()),
        ])->saveQuietly();
        $record->recalculateTotals();
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()->success()->title('Orden de servicio creada.');
    }
}
