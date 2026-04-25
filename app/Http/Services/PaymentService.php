<?php
namespace App\Http\Services;

use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use App\Contracts\PaymentOperatorInterface;

class PaymentService
{
    protected PaymentOperatorInterface $operator;

    public function __construct(protected string $countryCode, protected string $operatorCode)
    {
        $this->validateCountryOperator($countryCode, $operatorCode);
        $this->operator = PaymentOperatorFactory::create($operatorCode);
    }

    public function initializePayment(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create([
                'identifier' => $this->generateReference(),
                'amount' => $data['amount'],
                'phone_number' => $data['phone'],
                'country_code' => $this->countryCode,
                'payment_method' => $this->operatorCode,
                'status' => 'pending',
                'user_id' => $data['user_id'] ?? null,
                'owner_type' => $data['owner_type'] ?? null,
                'owner_id' => $data['owner_id'] ?? null,
            ]);

            $result = $this->operator->initializePayment(array_merge($data, [
                'tx_reference' => $transaction->tx_reference,
                'payment_method' => $transaction->payment_method,
                'identifier' => $transaction->identifier,
            ]));

            if ($result['status']) {
                $transaction->update([
                    'external_transaction_id' => $result['data']['id'] ?? null,
                    'status' => 'initialized'
                ]);
            } else {
                $transaction->update(['status' => 'failed']);
            }

            return $result;
        });
    }

    public function checkTransactionStatus(string $reference): array
    {
        $transaction = Transaction::where('reference', $reference)->firstOrFail();

        $result = $this->operator->checkTransactionStatus(
            $transaction->external_transaction_id
        );

        if ($result['status']) {
            $transaction->update([
                'status' => $this->mapStatus($result['data']['status'])
            ]);
        }

        return $result;
    }

    protected function validateCountryOperator(string $countryCode, string $operatorCode): void
    {
        $exists = DB::table('countries')
            ->join('country_operators', 'countries.id', '=', 'country_operators.country_id')
            ->join('payment_operators', 'country_operators.payment_operator_id', '=', 'payment_operators.id')
            ->where('countries.code', $countryCode)
            ->where('payment_operators.code', $operatorCode)
            ->where('countries.is_active', true)
            ->where('payment_operators.is_active', true)
            ->where('country_operators.is_active', true)
            ->exists();

        if (!$exists) {
            throw new \InvalidArgumentException("Operator {$operatorCode} not available in {$countryCode}");
        }
    }

    protected function generateReference(): string
    {
        return 'PAY_' . strtoupper(Str::random(12));
    }

    protected function mapStatus(string $externalStatus): string
    {
        return match ($externalStatus) {
            'success', 'completed', 'successful', 'approved' => 'completed',
            'pending', 'processing' => 'pending',
            'failed', 'error', 'cancelled' => 'failed',
            default => 'unknown'
        };
    }
}
