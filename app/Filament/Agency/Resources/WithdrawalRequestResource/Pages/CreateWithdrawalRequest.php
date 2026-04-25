<?php

namespace App\Filament\Agency\Resources\WithdrawalRequestResource\Pages;

use Filament\Actions;
use App\Models\Company;
use Filament\Facades\Filament;
use App\Http\Services\WalletService;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Agency\Resources\WithdrawalRequestResource;

class CreateWithdrawalRequest extends CreateRecord
{
    protected static string $resource = WithdrawalRequestResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        try {
            $company = Filament::getTenant();
            $walletService = app(WalletService::class);

            $withdrawal = $walletService->requestWithdrawal(
                $company,
                $data['amount'],
                $data['payment_method'],
                []
            );

            if (!empty($data['reason'])) {
                $withdrawal->update(['reason' => $data['reason']]);
            }

            return $withdrawal;

        } catch (\Exception $e) {
            Notification::make()
                ->title('Erreur')
                ->body($e->getMessage())
                ->danger()
                ->send();

            throw $e;
        }
    }

    protected function afterCreate(): void
    {
        $withdrawal = $this->record;

        if ($withdrawal->status === 'approved') {
            Notification::make()
                ->title('Demande auto-approuvée !')
                ->body('Montant ≤ 100k FCFA - Traitement en cours')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Demande créée')
                ->body('En attente d\'approbation - Fonds bloqués')
                ->success()
                ->send();
        }
    }
}
