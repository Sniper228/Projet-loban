<?php

namespace App\Filament\Pages\Tenancy;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Pages\Tenancy\EditTenantProfile;

class EditTeamProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Profile de l\'agence';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                    FileUpload::make('logo')
                    ->label('Logo')
                    ->directory('logo')
                     ->image()
                     ->downloadable()
                      ->avatar()
                    ->maxSize(10240),
                TextInput::make('name'),

            ]);
    }
}
