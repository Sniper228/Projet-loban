<?php

namespace App\Filament\Resources\PricingRuleTemplateResource\Pages;

use App\Filament\Resources\PricingRuleTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPricingRuleTemplates extends ListRecords
{
    protected static string $resource = PricingRuleTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
