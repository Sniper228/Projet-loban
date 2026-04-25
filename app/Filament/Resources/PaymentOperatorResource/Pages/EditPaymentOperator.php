<?php

namespace App\Filament\Resources\PaymentOperatorResource\Pages;

use App\Filament\Resources\PaymentOperatorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPaymentOperator extends EditRecord
{
    protected static string $resource = PaymentOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
