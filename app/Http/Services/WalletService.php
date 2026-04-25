<?php
namespace App\Http\Services;

use App\Models\User;
use App\Models\Pilote;
use App\Models\Wallet;
use App\Models\Company;
use Illuminate\Support\Str;
use App\Models\PendingCommission;
use App\Models\WalletTransaction;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class WalletService
{
    public function deposit($owner, float $amount, ?string $description, array $metadata = [])
    {
        if (!$owner->canDeposit()) {
            throw new \Exception('Cette entité ne peut pas effectuer de dépôts');
        }

        return DB::transaction(function () use ($owner, $amount, $description, $metadata) {
            $wallet = $owner->wallet ?? $owner->createWalletIfNotExists();
            $wallet = $owner->wallet()->lockForUpdate()->first();

            $balanceBefore = $wallet->balance;
            $wallet->balance += $amount;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $wallet->balance,
                'description' => $description ?? 'Dépôt sur le compte',
                'metadata' => array_merge($metadata, [
                    'owner_type' => get_class($owner),
                    'owner_id' => $owner->id
                ]),
                'status' => 'completed',
                // 'processed_by' => auth()->id()
            ]);

            return $wallet->fresh();
        });
    }
    public function creditWallet($owner, float $amount, string $description, array $metadata = [], string $type = 'payment_received', $relatedEntity = null)
    {
        $wallet = $owner->wallet ?? $owner->createWalletIfNotExists();
        $wallet = $owner->wallet()->lockForUpdate()->first();

        $balanceBefore = $wallet->balance;
        $wallet->balance += $amount;
        $wallet->save();

        WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => $type,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $wallet->balance,
            'description' => $description,
            'metadata' => array_merge($metadata, [
                'owner_type' => get_class($owner),
                'owner_id' => $owner->id
            ]),
            'related_entity_type' => $relatedEntity ? get_class($relatedEntity) : null,
            'related_entity_id' => $relatedEntity?->id,
            'status' => 'completed',
            // 'processed_by' => auth()->id()
        ]);

        return $wallet;
    }
    public function debitWallet($owner, float $amount, string $description, array $metadata = [], string $type = 'debit', $relatedEntity = null)
    {
        $wallet = $owner->wallet ?? throw new \Exception('Aucun portefeuille trouvé');

        if ($wallet->balance < $amount) {
            throw new \Exception('Solde insuffisant');
        }

        $wallet = $owner->wallet()->lockForUpdate()->first();

        $balanceBefore = $wallet->balance;
        $wallet->balance -= $amount;
        $wallet->save();

        WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => $type,
            'amount' => -$amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $wallet->balance,
            'description' => $description,
            'metadata' => array_merge($metadata, [
                'owner_type' => get_class($owner),
                'owner_id' => $owner->id
            ]),
            'related_entity_type' => $relatedEntity ? get_class($relatedEntity) : null,
            'related_entity_id' => $relatedEntity?->id,
            'status' => 'completed',
            'processed_by' => Auth::id()
        ]);

        return $wallet;
    }
    public function processRidePayment($transport, float $totalAmount)
    {
        return DB::transaction(function () use ($transport, $totalAmount) {
            $client = $transport->customer;
            $company = $transport->company;
            $najahCompany = Company::where('main', true)->first();
            if ($transport->payment_method === 'cash_on_delivery') {
                return $this->processCashOnDeliveryPayment($transport, $totalAmount);
            }
            $this->debitWallet($client, $totalAmount, 'Paiement course #' . $transport->id);
            $najahAmount = $totalAmount * 0.15;
            $companyAmount = $totalAmount - $najahAmount;

            $this->creditWallet($najahCompany, $najahAmount, 'Commission Najah course #' . $transport->id, [
                'transport_id' => $transport->id,
                'type' => 'commission',
                'total_amount' => $totalAmount,
                'percentage' => 15
            ], 'commission', $transport);

            $this->creditWallet($company, $companyAmount, 'Paiement compagnie course #' . $transport->id, [
                'transport_id' => $transport->id,
                'type' => 'commission',
                'total_amount' => $totalAmount,
                'percentage' => 85
            ], 'payment_received', $transport);

            return [
                'company_amount' => $companyAmount,
                'transport_id' => $transport->id,
                'payment_method' => 'online'
            ];
        });
    }

    public function requestWithdrawal($owner, float $amount, string $paymentMethod, array $paymentDetails)
    {
        if (!$owner->canWithdraw()) {
            throw new \Exception('Cette entité ne peut pas effectuer de retraits');
        }

        return DB::transaction(function () use ($owner, $amount, $paymentMethod, $paymentDetails) {
            $wallet = $owner->wallet;

            if (!$wallet || $wallet->balance < $amount) {
                throw new \Exception('Solde insuffisant');
            }

            // Bloquer le montant
            $wallet = $owner->wallet()->lockForUpdate()->first();
            $wallet->pending_balance += $amount;
            $wallet->save();

            // Créer la demande de retrait
            $withdrawal = WithdrawalRequest::create([
                'wallet_id' => $wallet->id,
                'ownerable_type' => get_class($owner),
                'ownerable_id' => $owner->id,
                'amount' => $amount,
                'status' => 'pending',
                'payment_method' => $paymentMethod,
                'payment_details' => $paymentDetails,
            ]);

            // Auto-approbation pour petits montants selon le type
            $autoApprovalLimit = match (get_class($owner)) {
                Pilote::class => config('wallet.driver_auto_approval_limit', 25000),
                Company::class => config('wallet.company_auto_approval_limit', 100000),
                default => 0
            };

            if ($amount <= $autoApprovalLimit) {
                return $this->approveWithdrawal($withdrawal);
            }

            // Notification pour gros montants
            if ($amount > config('wallet.notification_limit', 50000)) {
                //  event(new LargeWithdrawalRequested($withdrawal));
            }

            return $withdrawal;
        });
    }

    public function approveWithdrawal(WithdrawalRequest $withdrawal, ?User $approver = null)
    {
        // return  $withdrawal->status;
        // if ($withdrawal->status !== 'pending') {
        //     throw new \Exception('Cette demande ne peut plus être modifiée');
        // }

        return DB::transaction(function () use ($withdrawal, $approver) {
            $wallet = Wallet::where('id', $withdrawal->wallet_id)->lockForUpdate()->first();

            // Débiter le wallet
            $balanceBefore = $wallet->balance;
            $wallet->balance -= $withdrawal->amount;
            $wallet->pending_balance -= $withdrawal->amount;
            $wallet->save();

            // Créer la transaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'withdrawal',
                'amount' => -$withdrawal->amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $wallet->balance,
                'description' => 'Retrait approuvé #' . $withdrawal->id,
                'metadata' => [
                    'withdrawal_id' => $withdrawal->id,
                    'payment_method' => $withdrawal->payment_method,
                    'auto_approved' => is_null($approver)
                ],
                'status' => 'completed',
                'processed_by' => $approver?->id ?? null
            ]);

            // Mettre à jour la demande
            $withdrawal->update([
                'status' => 'approved',
                'approved_by' => $approver?->id,
                'approved_at' => now(),
            ]);

            // Déclencher le processus de paiement externe
            //  event(new WithdrawalApproved($withdrawal));

            return $withdrawal;
        });
    }
    /**
     * Traiter le paiement à la livraison
     */
    private function processCashOnDeliveryPayment($transport, float $totalAmount)
    {
        $company = $transport->company;
        //  $najahCompany = Company::where('main', true)->first();

        $najahAmount = $totalAmount * 0.15;
        $companyAmount = $totalAmount - $najahAmount;

        PendingCommission::create([
            'id' => Str::uuid(),
            'transport_id' => $transport->id,
            'company_id' => $company->id,
            'customer_id' => $transport->customer_id,
            'total_amount' => $totalAmount,
            'najah_commission' => $najahAmount,
            'company_amount' => $companyAmount,
            'status' => 'pending',
            'payment_method' => 'cash_on_delivery',
            'due_date' => now()->addDays(3),
            'metadata' => [
                'transport_id' => $transport->id,
                'najah_percentage' => 15,
                'company_percentage' => 85
            ]
        ]);

        $transport->update([
            'payment_status' => 'paid_cash',
            'payment_confirmed_at' => now()
        ]);

        Log::info('Paiement à la livraison enregistré', [
            'transport_id' => $transport->id,
            'total_amount' => $totalAmount,
            'najah_commission' => $najahAmount,
            'company_amount' => $companyAmount
        ]);

        return [
            'company_amount' => $companyAmount,
            'transport_id' => $transport->id,
            'payment_method' => 'cash_on_delivery',
            'status' => 'pending_commission'
        ];
    }

}
