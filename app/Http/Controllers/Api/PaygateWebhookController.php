<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\PaygateService;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaygateWebhookController extends Controller
{
    public function __invoke(Request $request, PaygateService $paygate)
    {
        $data = $request->all();
        $identifier = $data['identifier'] ?? null;
        if (! $identifier) {
            return response()->json(['message' => 'Identifiant manquant'], 400);
        }

        $status = $paygate->verifyByIdentifier($identifier);

        if (! isset($status['status']) || $status['status'] != 0) {
            return response()->json(['message' => 'Paiement non confirmé ou échec de vérification'], 400);
        }
        $transaction = Transaction::where('identifier', $data['identifier'])->first();

        if (! $transaction) {
            return response()->json(['message' => 'Transaction non trouvée.'], 404);
        }

        $transaction->update([
            'tx_reference' => $data['tx_reference'],
            'payment_reference' => $data['payment_reference'] ?? null,
            'amount' => $data['amount'],
            'paid_at' => Carbon::parse($data['datetime']),
            'payment_method' => $data['payment_method'],
            'phone_number' => $data['phone_number'],
            'status' => 'paid',
        ]);

        $wallet = $transaction->user->wallet;
        if ($wallet) {
            $wallet->credit($transaction->amount, 'Dépôt confirmé via PayGate');
        }

        return response()->json(['message' => 'OK'], 200);
    }
}
