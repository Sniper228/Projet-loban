<?php

namespace App\Filament\Agency\Resources\AgencyVehicleSettingResource\Pages;

use App\Filament\Agency\Resources\AgencyVehicleSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAgencyVehicleSetting extends EditRecord
{
    protected static string $resource = AgencyVehicleSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
