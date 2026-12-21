<?php

namespace App\Filament\Dashboard\Resources\Customers\Pages;

use App\Filament\Dashboard\Resources\Customers\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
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
