<?php

namespace App\Filament\Agency\Widgets;

use App\Models\Vehicle;
use Filament\Widgets\ChartWidget;

class VehicleTypeDistributionChart extends ChartWidget
{
    protected static ?string $heading = 'Types de véhicules';

    protected function getData(): array
    {
        $types = Vehicle::query()
            ->selectRaw('vehicle_type_id, COUNT(*) as count')
            ->groupBy('vehicle_type_id')
            ->get()
            ->mapWithKeys(fn ($row) => [
                optional($row->vehicleType)->name ?? 'Inconnu' => $row->count,
            ]);

        return [
            'datasets' => [[
                'label' => 'Répartition',
                'data' => $types->values(),
            ]],
            'labels' => $types->keys(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
