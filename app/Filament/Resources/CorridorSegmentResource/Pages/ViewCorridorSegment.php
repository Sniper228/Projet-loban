<?php

namespace App\Filament\Resources\CorridorSegmentResource\Pages;

use App\Filament\Resources\CorridorSegmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCorridorSegment extends ViewRecord
{
    protected static string $resource = CorridorSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
