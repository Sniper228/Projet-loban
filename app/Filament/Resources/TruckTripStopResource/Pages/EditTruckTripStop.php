<?php

namespace App\Filament\Resources\TruckTripStopResource\Pages;

use App\Filament\Resources\TruckTripStopResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTruckTripStop extends EditRecord
{
    protected static string $resource = TruckTripStopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
