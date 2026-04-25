<?php

namespace App\Filament\Agency\Resources\WithdrawalRequestResource\Pages;

use App\Filament\Agency\Resources\WithdrawalRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewWithdrawalRequest extends ViewRecord
{
    protected static string $resource = WithdrawalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
