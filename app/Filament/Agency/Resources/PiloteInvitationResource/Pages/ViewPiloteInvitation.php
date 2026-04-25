<?php

namespace App\Filament\Agency\Resources\PiloteInvitationResource\Pages;

use App\Filament\Agency\Resources\PiloteInvitationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPiloteInvitation extends ViewRecord
{
    protected static string $resource = PiloteInvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Les invitations ne sont pas modifiables après création
        ];
    }
}
