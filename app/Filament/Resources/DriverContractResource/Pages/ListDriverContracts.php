<?php

namespace App\Filament\Resources\DriverContractResource\Pages;

use App\Filament\Resources\DriverContractResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDriverContracts extends ListRecords
{
    protected static string $resource = DriverContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
