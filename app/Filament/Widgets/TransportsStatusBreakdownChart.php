<?php

namespace App\Filament\Widgets;

use App\Models\Transport;
use Filament\Widgets\ChartWidget;

class TransportsStatusBreakdownChart extends ChartWidget
{
   protected static ?string $heading = 'Répartition des statuts de course';

    protected function getData(): array
    {
        $statuses = ['pending', 'cancelled', 'completed'];

        $data = array_map(fn ($status) => Transport::where('status', $status)->count(), $statuses);

        return [
            'datasets' => [
                [
                    'label' => 'Nombre de courses',
                    'data' => $data,
                    'backgroundColor' => ['#f59e0b', '#ef4444', '#10b981'],
                ],
            ],
            'labels' => ['En attente', 'Annulées', 'Terminées'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
