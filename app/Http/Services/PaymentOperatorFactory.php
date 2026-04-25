<?php
namespace App\Http\Services;

use App\Models\PaymentOperator;
use App\Contracts\PaymentOperatorInterface;
use Illuminate\Support\Facades\Cache;


class PaymentOperatorFactory
{
    public static function create(string $operatorCode): PaymentOperatorInterface
    {
        $operator = Cache::remember("operator_{$operatorCode}", 3600, function () use ($operatorCode) {
            return PaymentOperator::where('code', $operatorCode)
                ->where('is_active', true)
                ->firstOrFail();
        });

        $adapterClass = $operator->adapter_class;

        if (!class_exists($adapterClass)) {
            throw new \InvalidArgumentException("Adapter {$adapterClass} not found");
        }

        return new $adapterClass($operator->config);
    }
}
