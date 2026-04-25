<?php

namespace App\Filament\Agency\Resources\PiloteInvitationResource\Pages;

use App\Filament\Agency\Resources\PiloteInvitationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPiloteInvitations extends ListRecords
{
    protected static string $resource = PiloteInvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
