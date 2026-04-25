<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Models\Wallet;
use App\Filament\Resources\WalletResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateWallet extends CreateRecord
{
    protected static string $resource = WalletResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
      protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Validation avant création
        if (isset($data['ownerable_type']) && isset($data['ownerable_id'])) {
            $exists = Wallet::where('ownerable_type', $data['ownerable_type'])
                           ->where('ownerable_id', $data['ownerable_id'])
                           ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'ownerable' => 'Un wallet existe déjà pour cette ressource.'
                ]);
            }
        }

        return $data;
    }
}
