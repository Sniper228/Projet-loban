<?php

namespace App\Filament\Resources\DriverContractResource\Pages;

use App\Filament\Resources\DriverContractResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDriverContract extends EditRecord
{
    protected static string $resource = DriverContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
