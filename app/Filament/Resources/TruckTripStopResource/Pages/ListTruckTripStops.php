<?php

namespace App\Filament\Resources\TruckTripStopResource\Pages;

use App\Filament\Resources\TruckTripStopResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTruckTripStops extends ListRecords
{
    protected static string $resource = TruckTripStopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
