<?php

namespace App\Filament\Resources\PiloteResource\Pages;

use App\Filament\Resources\PiloteResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPilotes extends ListRecords
{
    protected static string $resource = PiloteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
