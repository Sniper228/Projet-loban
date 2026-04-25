<?php

namespace App\Filament\Resources\PricingRuleTemplateResource\Pages;

use App\Filament\Resources\PricingRuleTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPricingRuleTemplate extends EditRecord
{
    protected static string $resource = PricingRuleTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
