<?php

namespace App\Filament\Resources\CountryOperatorResource\Pages;

use App\Filament\Resources\CountryOperatorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCountryOperators extends ListRecords
{
    protected static string $resource = CountryOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
