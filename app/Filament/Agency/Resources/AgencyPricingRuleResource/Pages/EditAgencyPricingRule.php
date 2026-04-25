<?php

namespace App\Filament\Agency\Resources\AgencyPricingRuleResource\Pages;

use App\Filament\Agency\Resources\AgencyPricingRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAgencyPricingRule extends EditRecord
{
    protected static string $resource = AgencyPricingRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
