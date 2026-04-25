<?php

namespace App\Filament\Agency\Widgets;

use App\Models\Company;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CompanyOverviewStats extends BaseWidget
{
    protected function getStats(): array
    {
        $company = Filament::getTenant();

        if (! $company instanceof Company) {
            return [];
        }

        $rides = $company->transports();
        $vehicles = $company->vehicles();

        $revenue = $rides->sum('total_price');
        $rideCount = $rides->count();
        $balance = $company->getWalletBalance();
        $uniqueCustomers = $rides->distinct('customer_id')->count();

        return [
            Stat::make('Courses totales', $rideCount),
            Stat::make('Chiffre d’affaires', number_format($revenue, 0, ',', ' ').' FCFA'),
            Stat::make('Véhicules', $vehicles->count()),
            Stat::make('Solde dans le portefeuille', number_format($balance, 0, ',', ' ').' FCFA'),
        ];
    }
}
