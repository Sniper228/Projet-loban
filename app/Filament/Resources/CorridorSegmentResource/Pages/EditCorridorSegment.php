<?php

namespace App\Filament\Resources\CorridorSegmentResource\Pages;

use App\Filament\Resources\CorridorSegmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCorridorSegment extends EditRecord
{
    protected static string $resource = CorridorSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
