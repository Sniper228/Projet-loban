<?php
namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum TransportPaymentMethod: string implements HasLabel
{
    case CashOnDelivery = 'cash_on_delivery';
    case Online = 'online';


    public function getLabel(): ?string
    {
        return match ($this) {
            self::Online => 'Mobile Money',
            self::CashOnDelivery => 'Espèces',
        };
    }
}
