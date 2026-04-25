<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use App\Models\Company;
use App\Models\Transport;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class TopCompaniesTable extends BaseWidget
{
   protected static ?string $heading = 'Compagnies les plus actives';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $total = Transport::where('status', 'completed')->count();

        return $table
            ->query(
                Company::query()
                    ->select([
                        'companies.id',
                        'companies.name',
                        DB::raw('COUNT(transports.id) as completed_count'),
                        DB::raw("ROUND((COUNT(transports.id) / $total) * 100, 1) as percentage")
                    ])
                    ->join('transports', 'companies.id', '=', 'transports.company_id')
                    ->where('transports.status', 'completed')
                    ->groupBy('companies.id', 'companies.name')
                    ->orderByDesc('percentage')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Compagnie')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('completed_count')
                    ->label('Courses terminées')
                    ->sortable(),

               TextColumn::make('percentage')
                ->label('Part (%)')
                ->formatStateUsing(function ($state) {
                    $color = $state >= 60 ? 'green' : ($state >= 30 ? 'orange' : 'red');
                    return <<<HTML
                        <div style="display: flex; align-items: center;">
                            <div style="width: 100px; background: #e5e7eb; height: 8px; border-radius: 4px; margin-right: 8px;">
                                <div style="width: {$state}%; height: 8px; border-radius: 4px; background-color: {$color};"></div>
                            </div>
                            <span style="font-size: 0.875rem;">{$state}%</span>
                        </div>
                    HTML;
                })
                ->html(),
            ]);
    }
}
