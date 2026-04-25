<?php

namespace App\Filament\Resources\TruckTripResource\Pages;

use App\Filament\Resources\TruckTripResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTruckTrips extends ListRecords
{
    protected static string $resource = TruckTripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
