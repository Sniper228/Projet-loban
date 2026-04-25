<?php

namespace App\Filament\Agency\Resources\TransportResource\Pages;

use App\Filament\Agency\Resources\TransportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransport extends EditRecord
{
    protected static string $resource = TransportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
