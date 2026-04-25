<?php

namespace App\Filament\Resources\PaymentOperatorResource\Pages;

use App\Filament\Resources\PaymentOperatorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPaymentOperators extends ListRecords
{
    protected static string $resource = PaymentOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
