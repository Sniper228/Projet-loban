<?php
namespace App\Http\Services\PaymentOperators;

use App\Http\Services\PaymentOperators\AbstractPaymentOperator;


class FloozTogoAdapter extends AbstractPaymentOperator
{
    protected function buildHeaders(): array
    {
        return [
            // 'X-API-Key' => $this->config['api_key'],
            // 'X-Secret' => $this->config['secret'],
            'Content-Type' => 'application/json'
        ];
    }

    public function initializePayment(array $data): array
    {
        $payload = $this->formatPaymentRequest($data);
        return $this->makeRequest('post', '/api/v1/pay', $payload);
    }

    protected function formatPaymentRequest(array $data): array
    {
        return [
            'network' => $data['payment_method'],
            'identifier' => $data['identifier'],
            'amount' => $data['amount'],
            'phone_number' => $data['phone_number'] ?? '',
            'auth_token' => $this->config['api_key'] ??'',
        ];
    }


    public function checkTransactionStatus(string $transactionId): array
    {
        return $this->makeRequest('get', "/v2/payments/status/{$transactionId}");
    }

    public function processWebhook(array $data): array
    {
        return [
            'transaction_id' => $data['ref_commande'],
            'status' => $data['statut_transaction'],
            'amount' => $data['montant'],
            'reference' => $data['reference_commande']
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
