<?php

namespace App\Filament\Resources\TariffRuleResource\Pages;

use App\Filament\Resources\TariffRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTariffRule extends EditRecord
{
    protected static string $resource = TariffRuleResource::class;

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
