<?php

namespace App\Http\Services\Processors;

use App\Contracts\TransportPaymentProcessor;
use App\Jobs\ProcessFretPayment;
use App\Models\Transport;

class FretPaymentProcessor implements TransportPaymentProcessor
{
    public function handle(Transport $transport): void
    {
        ProcessFretPayment::dispatch(
            $transport->id
        );
    }
}
