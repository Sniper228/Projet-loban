<?php

namespace App\Filament\Resources\CorridorResource\Pages;

use App\Filament\Resources\CorridorResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCorridor extends ViewRecord
{
    protected static string $resource = CorridorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
