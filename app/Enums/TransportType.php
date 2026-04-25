<?php
namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum TransportType: string implements HasLabel
{
    case Fret = 'fret';
    case Urban = 'urban';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Fret => 'Fret',
            self::Urban => 'Urbain',
        };
    }
}

