<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

use function Laravel\Prompts\info;

class AfrikSmsService
{
    protected string $clientId;
    protected string $apiKey;
    protected string $senderId;

    public function __construct()
    {
        $this->clientId = config('services.afriksms.client_id');
        $this->apiKey = config('services.afriksms.api_key');
        $this->senderId = config('services.afriksms.sender_id', 'Loban');
    }

    public function send(string $phone, string $message)
    {

        try {
            $client = new Client();

            $response = $client->get('https://api.afriksms.com/api/web/web_v1/outbounds/send', [
                'query' => [
                    'ClientId'      => '85577181',
                    'ApiKey'        => 'U3gMSUIGaeHL0fXTRLxBPhT0Pd9jbJfA',
                    'SenderId'      => 'Loban',
                    'Message'       => $message,
                    'MobileNumbers' => $phone,
                ],
            ]);

            $body = $response->getBody();
            info($body);
          
        } catch (\Throwable $th) {
            info($th->getMessage());
           
        }
    }
}
