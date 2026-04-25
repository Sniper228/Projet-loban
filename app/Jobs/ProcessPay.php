<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Company;
use App\Models\Transport;
use Illuminate\Bus\Queueable;
use App\Models\PendingCommission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Services\WalletService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use App\Notifications\TransportDebitNotification;

class ProcessPay implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $userId;

    public $companyId;

    public $transportId;

    public $amount;

    public $arrivalAddress;

    public function __construct($userId, $companyId, $transportId, $amount, $arrivalAddress)
    {
        $this->userId = $userId;
        $this->companyId = $companyId;
        $this->transportId = $transportId;
        $this->amount = $amount;
        $this->arrivalAddress = $arrivalAddress;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            DB::beginTransaction();

            $user = User::findOrFail($this->userId);
            $company = Company::findOrFail($this->companyId);
            $transport = Transport::findOrFail($this->transportId);

            $walletService = app(WalletService::class);
            if ($transport->payment_method == 'cash_on_delivery') {
                $this->handleCashOnDeliveryPayment($transport, $company, $walletService);
            } else {
                $this->handleOnlinePayment($transport, $user, $company, $walletService);
            }

            DB::commit();

            Log::info('Paiement de transport traité avec succès', [
                'user_id' => $this->userId,
                'company_id' => $this->companyId,
                'transport_id' => $this->transportId,
                'amount' => $this->amount,
                'payment_method' => $transport->payment_method,
                'status' => $paymentResult['status'] ?? 'completed'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur lors du traitement du paiement de transport', [
                'user_id' => $this->userId,
                'company_id' => $this->companyId,
                'transport_id' => $this->transportId,
                'amount' => $this->amount,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $transport = Transport::find($this->transportId);
            if ($transport) {
                $transport->update([
                    'payment_status' => 'failed',
                    'payment_error' => $e->getMessage(),
                ]);
                $user = User::find($this->userId);
                if ($user) {

                }
            }

            throw $e;
        }
    }

    /**
     * cash on delivery
     */
    private function handleCashOnDeliveryPayment($transport, $company, $walletService): void
    {
        $pendingCommission = PendingCommission::where('transport_id', $transport->id)
            ->where('status', 'pending')
            ->first();

        if (!$pendingCommission) {
            throw new \Exception('Aucune commission en attente trouvée pour cette course.');
        }
        $commission = $pendingCommission->najah_commission;
        if (!$company->canAcceptCashPayment($commission)) {
            throw new \Exception('Wallet agence insuffisant pour la commission.');
        }

        $walletService->debitWallet(
            $company,
            $commission,
            'Commission course #' . $transport->id . ' (paiement cash)',
            [
                'transport_id' => $transport->id,
                'payment_method' => 'cash_on_delivery',
                'total_amount' => $pendingCommission->total_amount,
                'pending_commission_id' => $pendingCommission->id
            ],
            'commission',
            $transport
        );

        $najahCompany = Company::where('main', true)->first();
        $walletService->creditWallet(
            $najahCompany,
            $commission,
            'Commission course #' . $transport->id . ' (paiement cash)',
            [
                'transport_id' => $transport->id,
                'company_id' => $company->id,
                'payment_method' => 'cash_on_delivery',
                'total_amount' => $pendingCommission->total_amount,
                'percentage' => 15,
                'pending_commission_id' => $pendingCommission->id
            ],
            'commission',
            $transport
        );

        $pendingCommission->update([
            'status' => 'paid',
            'paid_at' => now(),
            'paid_amount' => $commission
        ]);
        $transport->update([
            'payment_status' => 'completed',
            'payment_processed_at' => now(),
        ]);

        Log::info('Paiement cash traité avec commission', [
            'transport_id' => $transport->id,
            'pending_commission_id' => $pendingCommission->id,
            'commission' => $commission,
            'company_wallet_balance' => $company->wallet->fresh()->balance
        ]);
    }
    /**
     *  en ligne
     */
    private function handleOnlinePayment($transport, $user, $company, $walletService): void
    {
        $walletService->processRidePayment($transport, $this->amount);

        $transport->update([
            'payment_status' => 'completed',
            'payment_processed_at' => now(),
        ]);

        $user->notify(new TransportDebitNotification(
            $transport,
            $this->amount,
            $company->name
        ));
    }
    /**
     * échec du job
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Job ProcessPay failed définitivement', [
            'user_id' => $this->userId,
            'transport_id' => $this->transportId,
            'amount' => $this->amount,
            'exception' => $exception->getMessage()
        ]);

        $transport = Transport::find($this->transportId);
        if ($transport) {
            $transport->update([
                'payment_status' => 'failed',
                'payment_error' => 'Job failed after retries: ' . $exception->getMessage(),
            ]);
        }
    }
}
