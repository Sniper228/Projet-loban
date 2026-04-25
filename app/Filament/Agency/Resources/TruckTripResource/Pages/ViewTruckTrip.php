<?php

namespace App\Filament\Agency\Resources\TruckTripResource\Pages;

use App\Filament\Agency\Resources\TruckTripResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTruckTrip extends ViewRecord
{
    protected static string $resource = TruckTripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
