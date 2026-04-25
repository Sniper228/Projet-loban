<?php
namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum PaymentMethod: string implements HasLabel
{
    case BankTransfer = 'bank_transfer';
    case MobileMoney = 'mobile_money';
  //  case Check = 'check';
    case Cash = 'cash';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::BankTransfer => 'Virement bancaire',
            self::MobileMoney => 'Mobile Money',
         //   self::Check => 'Chèque',
            self::Cash => 'Espèces',
        };
    }
}
