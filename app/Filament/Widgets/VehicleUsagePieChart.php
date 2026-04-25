<?php

namespace App\Filament\Widgets;

use App\Models\Transport;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class VehicleUsagePieChart extends ChartWidget
{
    protected static ?string $heading = 'Types de véhicules les plus utilisés';

    protected function getData(): array
    {
        $data = Transport::query()
            ->whereNotNull('transports.pilote_id')
            ->where('transports.status', 'completed')
            ->join('pilotes', 'transports.pilote_id', '=', 'pilotes.id')
            ->join('vehicles', 'pilotes.vehicle_id', '=', 'vehicles.id')
            ->join('vehicle_types', 'vehicles.vehicle_type_id', '=', 'vehicle_types.id')
            ->select('vehicle_types.name as label', DB::raw('COUNT(transports.id) as count'))
            ->groupBy('vehicle_types.name')
            ->orderByDesc('count')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Utilisation',
                    'data' => $data->pluck('count'),
                ],
            ],
            'labels' => $data->pluck('label'),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
