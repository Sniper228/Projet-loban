<?php

namespace App\Http\Services\Processors;

use App\Contracts\TransportPaymentProcessor;
use App\Jobs\ProcessUrbanPayment;
use App\Models\Transport;

class UrbanPaymentProcessor implements TransportPaymentProcessor
{
    public function handle(Transport $transport): void
    {
        ProcessUrbanPayment::dispatch(
            $transport->customer_id,
            $transport->company_id,
            $transport->id,
            $transport->total_price,
            $transport->arrival_address
        );
    }
}
