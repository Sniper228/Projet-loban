<?php

namespace App\Contracts;

use App\Models\Transport;

interface TransportPaymentProcessor
{
    public function handle(Transport $transport): void;
}
