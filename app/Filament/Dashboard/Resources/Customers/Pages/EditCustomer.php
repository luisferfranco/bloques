<?php

namespace App\Filament\Dashboard\Resources\Customers\Pages;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $isCompany = filled($data['company_name'] ?? null)
            || filled($data['trade_name'] ?? null)
            || filled($data['preferred_contact'] ?? null);

        $data['type'] = $isCompany ? 'company' : 'individual';

        if (! $isCompany) {
            $data['company_name'] = null;
            $data['trade_name'] = null;
            $data['preferred_contact'] = null;
        } else {
            $data['birth_date'] = null;
        }

        return $data;
    }
}
