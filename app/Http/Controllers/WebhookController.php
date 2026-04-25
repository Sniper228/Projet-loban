<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Services\PaymentOperatorFactory;
use App\Jobs\ProcessWalletDepositFromTransaction;

class WebhookController extends Controller
{
    public function fedapay(Request $request)
    {
        $payload = $request->all();
        Log::info('Webhook FedaPay reçu', $payload);
        try {
            $operator = PaymentOperatorFactory::create('momo');
            $webhookData = $operator->processWebhook($payload);
            $transaction = Transaction::where('external_transaction_id', $webhookData['id'])->first();

            if ($webhookData['close']) {
                Log::warning("Transaction non annuler", $webhookData);
                return view('payment.canceled');
            }
            if (!$transaction) {
                Log::warning("Transaction non trouvée pour le webhook FedaPay", $webhookData);
                return view('payment.unknow');
            }
            $transaction->update([
                'status' => $webhookData['status'],
                //'payment_method' => $webhookData['payment_method'],
                //'fees' => $webhookData['fees'],
            ]);

            if ($transaction->status === 'approved') {
                $this->handleBusinessLogic($transaction);
                return view('payment.success');
            }


        } catch (\Throwable $e) {
            Log::error('Erreur Webhook FedaPay', ['error' => $e->getMessage()]);
            return view('payment.failed');
        }
    }

    protected function handleBusinessLogic(Transaction $transaction)
    {
        // if ($transaction->status !== 'completed') {
        //     Log::info("Transaction non complétée, aucune recharge : " . $transaction->id);
        //     return;
        // }
        ProcessWalletDepositFromTransaction::dispatch($transaction);
        Log::info("Job de recharge du wallet dispatché pour la transaction : " . $transaction->id);
    }
}
