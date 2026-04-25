<?php
namespace App\Http\Services;

use App\Contracts\TransportPaymentProcessor;
use App\Enums\TransportType;
use App\Http\Services\Processors\FretPaymentProcessor;
use App\Http\Services\Processors\UrbanPaymentProcessor;
use App\Models\Transport;


class TransportPaymentFactory
{
    public static function make(Transport $transport): TransportPaymentProcessor
    {
        return match ($transport->transport_type) {
            TransportType::Urban->value => app(UrbanPaymentProcessor::class),
            TransportType::Fret->value => app(FretPaymentProcessor::class),
        };
    }
}
