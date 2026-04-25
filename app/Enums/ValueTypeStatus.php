<?php
namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum ValueTypeStatus: string implements HasLabel
{
    case Fixed = 'fixed';
    case Percent = 'percent';


    public function getLabel(): ?string
    {
    //  return $this->name;

        // or

        return match ($this) {
            self::Fixed => 'Fixe',
            self::Percent => 'Pourcentage',
        };
    }
}
