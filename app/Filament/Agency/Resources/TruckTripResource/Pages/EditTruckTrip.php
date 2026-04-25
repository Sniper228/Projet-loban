<?php

namespace App\Filament\Agency\Resources\TruckTripResource\Pages;

use App\Filament\Agency\Resources\TruckTripResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTruckTrip extends EditRecord
{
    protected static string $resource = TruckTripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
