<?php

namespace App\Filament\Agency\Resources\AgencyVehicleSettingResource\Pages;

use App\Filament\Agency\Resources\AgencyVehicleSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAgencyVehicleSetting extends ViewRecord
{
    protected static string $resource = AgencyVehicleSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
