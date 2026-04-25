<?php

namespace App\Filament\Agency\Resources\AgencyVehicleSettingResource\Pages;

use App\Filament\Agency\Resources\AgencyVehicleSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAgencyVehicleSettings extends ListRecords
{
    protected static string $resource = AgencyVehicleSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
