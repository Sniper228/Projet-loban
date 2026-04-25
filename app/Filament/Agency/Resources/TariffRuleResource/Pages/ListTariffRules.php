<?php

namespace App\Filament\Agency\Resources\TariffRuleResource\Pages;

use App\Filament\Agency\Resources\TariffRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTariffRules extends ListRecords
{
    protected static string $resource = TariffRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
