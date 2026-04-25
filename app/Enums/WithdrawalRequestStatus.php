<?php
namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum WithdrawalRequestStatus: string implements HasLabel
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Completed = 'completed';
    case Failed = 'failed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Approved => 'Approuvé',
            self::Rejected => 'Rejeté',
            self::Completed => 'Terminé',
            self::Failed => 'Échoué',
        };
    }
}
