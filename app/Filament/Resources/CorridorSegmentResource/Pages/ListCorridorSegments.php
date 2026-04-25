<?php

namespace App\Filament\Resources\CorridorSegmentResource\Pages;

use App\Filament\Resources\CorridorSegmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCorridorSegments extends ListRecords
{
    protected static string $resource = CorridorSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
