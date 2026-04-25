<?php

namespace App\Filament\Agency\Resources\TruckTripResource\Pages;

use App\Filament\Agency\Resources\TruckTripResource;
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
