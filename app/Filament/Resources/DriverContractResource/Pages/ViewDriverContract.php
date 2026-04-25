<?php

namespace App\Filament\Resources\DriverContractResource\Pages;

use App\Filament\Resources\DriverContractResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDriverContract extends ViewRecord
{
    protected static string $resource = DriverContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
