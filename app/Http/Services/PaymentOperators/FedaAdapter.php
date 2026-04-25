<?php
namespace App\Http\Services\PaymentOperators;


use FedaPay\FedaPay;
use FedaPay\Transaction;
use Illuminate\Support\Facades\Log;
use App\Http\Services\PaymentOperators\AbstractPaymentOperator;


class FedaAdapter extends AbstractPaymentOperator
{
    protected function buildHeaders(): array
    {
        return [
            'Content-Type' => 'application/json'
        ];
    }

    public function initializePayment(array $data): array
    {
        try {
            FedaPay::setApiKey($this->config['api_key']);
            FedaPay::setEnvironment('live');
            $transaction = Transaction::create([
                'description' => 'Payment for order',
                "callback_url" => $this->config['extra']['callback_url'],
                'amount' => $data['amount'],
                'currency' => ['iso' => 'XOF'],
            ]);
            Log::info("Payment API Request", [
                'operator' => static::class,
                'transaction' => $transaction,
            ]);
            return [
                'status' => $data['status'] ?? true,
                "data" => [
                    "id" => $transaction['id'] ?? null,
                    "info" => "success",
                    "message" => "link",
                    "url" => $transaction->generateToken()->url
                ]
            ];

        } catch (\Exception $e) {
            Log::error("Payment API Error", [
                'operator' => static::class,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'error' => $e->getMessage(),
                'code' => 'API_ERROR'
            ];
        }

    }

    protected function formatPaymentRequest(array $data): array
    {
        return [
            'description' => 'recharge portefeuille',
            'amount' => $data['amount'],
            'currency' => ['iso' => 'XOF'],
        ];
    }

    public function checkTransactionStatus(string $transactionId): array
    {
        return [];
    }

    public function processWebhook(array $data): array
    {
        return [
            'id' => $data['id'],
            'status' => $data['status'],
            'close' => $data['close'] ?? false,

        ];
    }

    public function refund(string $transactionId, float $amount): array
    {
        return $this->makeRequest('post', '/v2/payments/refund', [
            'ref_transaction' => $transactionId,
            'montant' => $amount
        ]);
    }

    public function getBalance(): array
    {
        return $this->makeRequest('get', '/v2/account/solde');
    }

    protected function parseResponse($response): array
    {
        if ($response->successful()) {
            $data = $response->json();
            return [
                'status' => $data['status'] ?? true,
                'data' => $data
            ];
        }

        return [
            'status' => false,
            'error' => $response->json()['error'] ?? 'Unknown error',
            'code' => $response->status()
        ];
    }
}
