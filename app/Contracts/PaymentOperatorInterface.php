<?php
namespace App\Contracts;

interface PaymentOperatorInterface
{
    public function initializePayment(array $data): array;
    public function checkTransactionStatus(string $transactionId): array;
    public function processWebhook(array $data): array;
    public function refund(string $transactionId, float $amount): array;
    public function getBalance(): array;
}
