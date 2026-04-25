<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\Http;

class PaygateService
{
    protected string $apiToken= "bfe407f6-3f48-4fd9-a57f-cbe13bfc378c";
    protected string $baseUrl = 'https://paygateglobal.com';



    public function payerDirect(string $phone, int $amount, string $identifier, string $network, string $description )
    {
        $payload = [
            'auth_token'    => $this->apiToken,
            'phone_number'  => $phone,
            'amount'        => $amount,
            'identifier'    => $identifier,
            'network'       => strtoupper($network),
        ];

        if ($description) {
            $payload['description'] = $description;
        }

        return Http::post($this->baseUrl . '/api/v1/pay', $payload)->json();
    }

    public function getPaymentUrl(string $identifier, int $amount, string $description = '', string $url = '', string $phone = '', string $network = '')
    {
        $params = [
            'token'      => $this->apiToken,
            'identifier' => $identifier,
            'amount'     => $amount,
        ];

        if ($description) $params['description'] = $description;
        if ($url)         $params['url'] = $url;
        if ($phone)       $params['phone'] = $phone;
        if ($network)     $params['network'] = $network;

        return $this->baseUrl . '/v1/page?' . http_build_query($params);
    }

    public function verifierPaiementParTxReference(string $txReference)
    {
        return Http::post($this->baseUrl . '/api/v1/status', [
            'auth_token'   => $this->apiToken,
            'tx_reference' => $txReference,
        ])->json();
    }

    public function verifyByIdentifier(string $identifier)
    {
        return Http::post($this->baseUrl . '/api/v2/status', [
            'auth_token' => $this->apiToken,
            'identifier' => $identifier,
        ])->json();
    }

    // public function consulterSolde()
    // {
    //     return Http::post($this->baseUrl . '/api/v1/check-balance', [
    //         'auth_token' => $this->apiToken,
    //     ])->json();
    // }

    // public function remboursement(string $phone, int $amount, string $reason, string $network, string $reference = '')
    // {
    //     $payload = [
    //         'auth_token'   => $this->apiToken,
    //         'phone_number' => $phone,
    //         'amount'       => $amount,
    //         'reason'       => $reason,
    //         'network'      => strtoupper($network),
    //     ];

    //     if ($reference) {
    //         $payload['reference'] = $reference;
    //     }

    //     return Http::post($this->baseUrl . '/api/v1/disburse', $payload)->json();
    // }
}
