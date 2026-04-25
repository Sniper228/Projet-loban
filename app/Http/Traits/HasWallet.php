<?php
namespace App\Http\Traits;

use App\Models\User;
use App\Models\Pilote;
use App\Models\Wallet;
use App\Models\Company;
use App\Models\WalletTransaction;
use App\Models\WithdrawalRequest;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasWallet
{
    public function wallet(): MorphOne
    {
        return $this->morphOne(Wallet::class, 'ownerable');
    }

    public function createWalletIfNotExists(): void
    {
        if (!$this->wallet()->exists()) {
            $this->wallet()->create(['balance' => 0]);
        }
    }
    // public function getWalletBalance(): float
    // {
    //     return $this->wallet?->balance ?? 0;
    // }

    // public function getAvailableBalance(): float
    // {
    //     return $this->wallet?->available_balance ?? 0;
    // }

    // Permissions selon le type d'entité
    public function canDeposit(): bool
    {
        return match (get_class($this)) {
            User::class => true,
            default => false
        };
    }

    public function canWithdraw(): bool
    {
        return match (get_class($this)) {
            Company::class, Pilote::class => true,
            default => false
        };
    }

    public function canReceivePayments(): bool
    {
        return match (get_class($this)) {
            Company::class, Pilote::class => true,
            default => false
        };
    }

    // Relations pour audit
    public function walletTransactions()
    {
        return $this->hasManyThrough(
            WalletTransaction::class,
            Wallet::class,
            'ownerable_id',
            'wallet_id',
            'id',
            'id'
        )->where('wallets.ownerable_type', get_class($this));
    }

    public function withdrawalRequests()
    {
        return $this->hasManyThrough(
            WithdrawalRequest::class,
            Wallet::class,
            'ownerable_id',
            'wallet_id',
            'id',
            'id'
        )->where('wallets.ownerable_type', get_class($this));
    }

    /**
     * Récupère le solde actuel du wallet
     * Méthode optimisée avec eager loading
     */
    public function getWalletBalance(): float
    {
        // Si la relation wallet n'est pas encore chargée, on la charge
        if (!$this->relationLoaded('wallet')) {
            $this->load('wallet');
        }

        return $this->wallet?->balance ?? 0.00;
    }

    /**
     * Récupère le solde disponible (balance - pending_balance)
     */
    public function getAvailableBalance(): float
    {
        if (!$this->relationLoaded('wallet')) {
            $this->load('wallet');
        }

        $wallet = $this->wallet;
        if (!$wallet) {
            return 0.00;
        }

        return ($wallet->balance ?? 0) - ($wallet->pending_balance ?? 0);
    }

    /**
     * Récupère le wallet avec eager loading si nécessaire
     */
    public function getWallet(): ?Wallet
    {
        if (!$this->relationLoaded('wallet')) {
            $this->load('wallet');
        }

        return $this->wallet;
    }

    /**
     * Récupère les informations complètes du wallet
     */
    public function getWalletInfo(): array
    {
        $wallet = $this->getWallet();

        if (!$wallet) {
            return [
                'balance' => 0.00,
                'pending_balance' => 0.00,
                'available_balance' => 0.00,
                'currency' => 'XOF', // ou votre devise par défaut
                'is_active' => false,
                'exists' => false
            ];
        }

        return [
            'balance' => $wallet->balance,
            'pending_balance' => $wallet->pending_balance,
            'available_balance' => $wallet->balance - $wallet->pending_balance,
            'currency' => $wallet->currency,
            'is_active' => $wallet->is_active,
            'exists' => true
        ];
    }

}
