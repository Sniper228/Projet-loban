<?php

namespace App\Filament\Agency\Widgets;

use Carbon\Carbon;
use App\Models\Transport;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class RevenuePerMonthChart extends ChartWidget
{
protected static ?string $heading = 'Revenus mensuels';

    protected function getData(): array
    {
        $data = Trend::model(Transport::class)
            ->between(start: now()->startOfYear(), end: now())
            ->perMonth()
            ->sum('total_price');

        return [
            'datasets' => [
                [
                    'label' => 'FCFA',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => Carbon::parse($value->date)->locale('fr')->isoFormat('MMM')),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
