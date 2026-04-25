<?php

namespace App\Filament\Resources\WalletResource\Pages;

use Filament\Actions;
use App\Models\Wallet;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\WalletResource;
use Illuminate\Validation\ValidationException;

class EditWallet extends EditRecord
{
    protected static string $resource = WalletResource::class;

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
