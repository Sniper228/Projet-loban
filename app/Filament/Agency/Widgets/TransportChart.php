<?php

namespace App\Filament\Agency\Widgets;

use App\Models\Transport;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class TransportChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        $activeFilter = $this->filter;
        $company = Filament::getTenant();

        $data = Trend::model(Transport::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count('id', fn ($query) => $query->where('company_id', $company->id));

        return [
            'datasets' => [
                [
                    'label' => 'Courses mensuelles',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => \Carbon\Carbon::parse($value->date)->translatedFormat('F')),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'week' => 'Last week',
            'month' => 'Last month',
            'year' => 'This year',
        ];
    }
    public function getDescription(): ?string
    {
        return 'Nombre de transports réalisés par mois cette année.';
    }
}
