<?php

namespace App\Filament\Dashboard\Resources\ServiceOrders\Pages;

use App\Filament\Dashboard\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditServiceOrder extends EditRecord
{
    protected static string $resource = ServiceOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (ServiceOrder $record): void {
                    if ($record->status === ServiceOrder::STATUS_DELIVERED || $record->items()->exists()) {
                        Notification::make()
                            ->title('No se puede eliminar una orden entregada o con trabajos registrados. Cancélala.')
                            ->danger()
                            ->send();

                        $this->halt();
                    }
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var ServiceOrder $record */
        $record = $this->record;
        $tenantId = Filament::getTenant()?->getKey();
        $customerId = $data['customer_id'] ?? $record->customer_id;
        $vehicleId = $data['vehicle_id'] ?? $record->vehicle_id;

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

        $newStatus = $data['status'] ?? $record->status;
        if ($newStatus !== $record->status && ! $record->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => 'Transición de estado no permitida.',
            ]);
        }

        $data['tenant_id'] = $tenantId;
        $data['subtotal'] = $record->subtotal;
        $data['discount'] = $record->discount;
        $data['tax'] = $record->tax;
        $data['total'] = $record->total;

        $promisedAt = $data['promised_at'] ?? $record->promised_at;
        if (in_array($newStatus, [ServiceOrder::STATUS_COMPLETED, ServiceOrder::STATUS_DELIVERED], true)) {
            $data['completed_at'] = $data['completed_at'] ?? $record->completed_at ?? now();
            if ($promisedAt && $data['completed_at'] < $promisedAt) {
                $data['completed_at'] = $promisedAt;
            }
        } else {
            $data['completed_at'] = $record->completed_at;
        }

        if ($newStatus === ServiceOrder::STATUS_DELIVERED) {
            $data['delivered_at'] = $data['delivered_at'] ?? $record->delivered_at ?? now();
            if (! empty($data['completed_at']) && $data['delivered_at'] < $data['completed_at']) {
                $data['delivered_at'] = $data['completed_at'];
            }
        } else {
            $data['delivered_at'] = $record->delivered_at;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var ServiceOrder $record */
        $record = $this->record;
        $record->recalculateTotals();
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()->success()->title('Orden de servicio actualizada.');
    }
}
