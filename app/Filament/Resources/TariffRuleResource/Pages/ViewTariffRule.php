<?php

namespace App\Filament\Resources\TariffRuleResource\Pages;

use App\Filament\Resources\TariffRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTariffRule extends ViewRecord
{
    protected static string $resource = TariffRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
