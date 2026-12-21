<?php

namespace App\Filament\Dashboard\Widgets;

use App\Models\Customer;
use App\Models\CustomerNotes;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class CustomersOverviewWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Resumen de clientes';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $tenantId = Filament::getTenant()?->getKey();

        $customers = Customer::query()
            ->when($tenantId, fn (Builder $query) => $query->where('tenant_id', $tenantId));

        $notes = CustomerNotes::query()
            ->when($tenantId, fn (Builder $query) => $query->where('tenant_id', $tenantId));

        $active = (clone $customers)->where('is_active', true)->count();
        $companies = (clone $customers)->where('type', 'company')->count();
        $withConsent = (clone $customers)->whereNotNull('marketing_consent_at')->count();
        $recentNotes = (clone $notes)->where('created_at', '>=', now()->subDays(30))->count();

        return [
            Stat::make('Clientes', (clone $customers)->count())
                ->description("{$active} activos")
                ->descriptionIcon('lucide-user-check')
                ->color('primary')
                ->chart($this->monthlyCounts(clone $customers)),
            Stat::make('Empresas', $companies)
                ->description('Clientes corporativos')
                ->descriptionIcon('lucide-building-2')
                ->color('info'),
            Stat::make('Interacciones (30d)', $recentNotes)
                ->description('Notas registradas')
                ->descriptionIcon('lucide-message-circle')
                ->color('success')
                ->chart($this->monthlyCounts(clone $notes)),
            Stat::make('Con consentimiento', $withConsent)
                ->description('Pueden recibir marketing')
                ->descriptionIcon('lucide-mail-check')
                ->color('warning'),
        ];
    }

    /**
     * @return array<int, int>
     */
    private function monthlyCounts(Builder $query): array
    {
        $counts = (clone $query)
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->select('created_at')
            ->get()
            ->groupBy(fn ($record): string => $record->created_at->format('Y-m'));

        $result = [];

        foreach (range(5, 0) as $monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            $result[] = $counts->get($date->format('Y-m'))?->count() ?? 0;
        }

        return $result;
    }
}
