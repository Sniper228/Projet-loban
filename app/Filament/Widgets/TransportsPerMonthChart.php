<?php

namespace App\Filament\Widgets;

use App\Models\Transport;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class TransportsPerMonthChart extends ChartWidget
{
    protected static ?string $heading = 'Évolution des courses par mois';

    protected function getData(): array
    {
        $data = Trend::model(Transport::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Courses',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate)->toArray(),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date)->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
