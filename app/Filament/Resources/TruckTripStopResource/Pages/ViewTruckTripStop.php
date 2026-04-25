<?php

namespace App\Filament\Resources\TruckTripStopResource\Pages;

use App\Filament\Resources\TruckTripStopResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTruckTripStop extends ViewRecord
{
    protected static string $resource = TruckTripStopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
