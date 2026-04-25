<?php

namespace App\Filament\Agency\Resources\AgencyPricingRuleResource\Pages;

use App\Filament\Agency\Resources\AgencyPricingRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAgencyPricingRule extends ViewRecord
{
    protected static string $resource = AgencyPricingRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
