<?php

namespace App\Filament\Agency\Resources\TransportResource\Pages;

use App\Filament\Agency\Resources\TransportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransports extends ListRecords
{
    protected static string $resource = TransportResource::class;

    protected function getHeaderActions(): array
    {
        return [
           
        ];
    }
}
