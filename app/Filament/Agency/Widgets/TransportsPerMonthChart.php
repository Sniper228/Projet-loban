<?php

namespace App\Filament\Agency\Widgets;

use App\Models\Transport;
use Filament\Facades\Filament;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class TransportsPerMonthChart extends ChartWidget
{
   protected static ?string $heading = 'Courses terminées par mois';

    protected static string $color = 'success';

 protected function getData(): array
{
    $tenant = Filament::getTenant();

    // On prépare le query builder avec les conditions nécessaires
    $query = Transport::query()
        ->when($tenant, fn ($q) => $q->where('company_id', $tenant->id))
        ->where('status', 'completed');

    // On passe ce builder à Trend
    $data = Trend::query($query)
        ->between(
            start: now()->startOfYear(),
            end: now()->endOfYear(),
        )
        ->perMonth()
        ->count();

    return [
        'datasets' => [
            [
                'label' => 'Courses terminées',
                'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
            ],
        ],
        'labels' => $data->map(fn (TrendValue $value) => $value->date),
    ];
}

    protected function getType(): string
    {
        return 'line';
    }
}
