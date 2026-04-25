<?php

namespace App\Filament\Agency\Resources\WithdrawalRequestResource\Pages;

use App\Filament\Agency\Resources\WithdrawalRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWithdrawalRequests extends ListRecords
{
    protected static string $resource = WithdrawalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Demande de retrait'),
        ];
    }
}
