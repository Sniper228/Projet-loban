<?php

namespace App\Http\Services;

use Exception;
use GuzzleHttp\Client;

class FcmService
{
    protected $firebaseUrl = 'https://fcm.googleapis.com/v1/projects/loban-5a4d4/messages:send';

    protected $serviceAccountPath;

    public function __construct()
    {
        $this->serviceAccountPath = base_path('service-account-file.json');
    }

    private function getAccessToken()
    {
        try {
            $client = new \Google_Client;
            $client->setAuthConfig($this->serviceAccountPath);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
            $client->useApplicationDefaultCredentials();
            $token = $client->fetchAccessTokenWithAssertion();

            return $token['access_token'];
        } catch (Exception $e) {
            throw new Exception('Failed to fetch access token: '.$e->getMessage());
        }
    }

    private function sendNotification($message)
    {
        $accessToken = $this->getAccessToken();

        $client = new Client;
        $response = $client->post($this->firebaseUrl, [
            'headers' => [
                'Authorization' => 'Bearer '.$accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => ['message' => $message],
        ]);
        // return json_decode($response->getBody(), true);
    }

    public function sendToUser(string $token, $title, $body, $data = [])
    {
        $message = [
            'token' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => $data,
        ];

        return $this->sendNotification($message);
    }

    public function sendToMultipleUsers($tokens, $title, $body, $data = [])
    {
        foreach ($tokens as $token) {
            $message = [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => $data,
            ];

            $this->sendNotification($message);
        }
    }
}
