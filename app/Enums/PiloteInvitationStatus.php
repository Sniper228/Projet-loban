<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PiloteInvitationStatus: string implements HasLabel
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Expired = 'expired';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Accepted => 'Acceptée',
            self::Rejected => 'Refusée',
            self::Expired => 'Expirée',
        };
    }
}

