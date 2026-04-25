<?php
namespace App\Http\Services\PaymentOperators;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use App\Contracts\PaymentOperatorInterface;


abstract class AbstractPaymentOperator implements PaymentOperatorInterface
{
    protected array $config;
    protected string $baseUrl;
    protected array $headers;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->baseUrl = $config['base_url'];
        $this->headers = $this->buildHeaders();
    }

    abstract protected function buildHeaders(): array;
    abstract protected function formatPaymentRequest(array $data): array;
    abstract protected function parseResponse(array $response): array;

    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        try {
            $response = Http::withHeaders($this->headers)
                        ->timeout(30)
                        ->retry(3, 1000)
                ->{$method}($this->baseUrl . $endpoint, $data);
            Log::info("Payment API Request", [
                'operator' => static::class,
                'method' => $method,
                'endpoint' => $endpoint,
                'status' => $response->status()
            ]);
            return $this->parseResponse($response);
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
}
