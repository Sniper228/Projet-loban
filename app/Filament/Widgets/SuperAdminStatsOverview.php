<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use App\Models\Pilote;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Transport;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class SuperAdminStatsOverview extends BaseWidget
{
   protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $totalCompanies = Company::count();
        $totalTransports = Transport::count();
        $revenue = Transport::sum('total_price');
        $vehiclesCount = Vehicle::count();
        $driversCount = User::count();
        $clientsCount = Pilote::count();
        // $driversCount = User::role('pilote')->count();
        // $clientsCount = User::role('client')->count();

        return [
            Stat::make('Total Partenaires', $totalCompanies)
                ->description('Toutes les compagnies')

                ->color('success'),
            Stat::make('Total trajets', $totalTransports)
                ->description('Tous les trajets effectués')
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),

            Stat::make('Chiffre d’affaires global', number_format($revenue, 0, ',', ' ') . ' FCFA')
                ->description('Somme totale de toutes les courses')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),

            Stat::make('Véhicules enregistrés', $vehiclesCount)
                ->description('Nombre total de véhicules')
               // ->descriptionIcon('heroicon-m-car')
                ->color('info'),

            Stat::make('Chauffeurs actifs', $driversCount)
                ->description('Utilisateurs avec rôle pilote')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('warning'),

            Stat::make('Clients', $clientsCount)
                ->description('Utilisateurs finaux ayant effectué des trajets')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray'),
        ];
    }
}
