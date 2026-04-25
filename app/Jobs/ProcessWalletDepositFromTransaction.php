<?php

namespace App\Jobs;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use App\Http\Services\WalletService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessWalletDepositFromTransaction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Transaction $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function handle(): void
    {
        try {
            $owner = $this->transaction->owner;

            if (!$owner) {
                Log::warning("Aucun propriétaire lié à la transaction : " . $this->transaction->id);
                return;
            }
            $walletService = new WalletService();
            $walletService->creditWallet(
                $owner,
                $this->transaction->amount,
                'Rechargement via FedaPay - Tx #' . $this->transaction->identifier,
                [
                    'transaction_id' => $this->transaction->id,
                    'external_tx_id' => $this->transaction->external_transaction_id,
                    'operator' => $this->transaction->payment_method
                ],
                'deposit',
                $this->transaction
            );

            Log::info("Wallet rechargé avec succès pour l'utilisateur #{$owner->id}, Tx #{$this->transaction->id}");

        } catch (\Throwable $e) {
            Log::error("Erreur dans ProcessWalletDepositFromTransaction : " . $e->getMessage(), [
                'transaction_id' => $this->transaction->id
            ]);

        }
    }
}
