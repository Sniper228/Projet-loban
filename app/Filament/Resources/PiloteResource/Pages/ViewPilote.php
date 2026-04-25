<?php

namespace App\Filament\Resources\PiloteResource\Pages;

use Filament\Actions;
use App\Models\Pilote;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\URL;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\PiloteResource;
use Filament\Infolists\Components\ImageEntry;

class ViewPilote extends ViewRecord
{
    protected static string $resource = PiloteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Grid::make(2)
                    ->schema([
                        // 👤 Informations personnelles
                        \Filament\Infolists\Components\Section::make('Informations personnelles')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('full_name')->label('Nom complet'),
                                \Filament\Infolists\Components\TextEntry::make('email')->label('Adresse e-mail'),
                                \Filament\Infolists\Components\TextEntry::make('phone')->label('Téléphone'),
                            ])
                            ->columns(2),

                        // 🏢 Attributions
                        \Filament\Infolists\Components\Section::make('Attributions')
                            ->schema([
                                \Filament\Infolists\Components\TextEntry::make('company.name')->label('Compagnie'),
                                \Filament\Infolists\Components\TextEntry::make('user.name')->label('Utilisateur lié'),
                            ])
                            ->columns(2),
                    ]),

                // 🧾 Documents requis
                \Filament\Infolists\Components\Section::make('Documents requis')
                    ->schema([
   
                        \Filament\Infolists\Components\SpatieMediaLibraryImageEntry::make('identity_document')
                            ->label('Pièce d’identité')
                            ->collection('identity_document'),

                        \Filament\Infolists\Components\SpatieMediaLibraryImageEntry::make('driving_license')
                            ->label('Permis de conduire')
                            ->collection('driving_license')
                        ,

                        \Filament\Infolists\Components\SpatieMediaLibraryImageEntry::make('vehicle_registration')
                            ->label('Carte grise')
                            ->collection('vehicle_registration'),

                        \Filament\Infolists\Components\SpatieMediaLibraryImageEntry::make('insurance_certificate')
                            ->label('Assurance')
                            ->collection('insurance_certificate'),
                    ])
                    ->columns(2)
                , // ✅ pour afficher les boutons HTML

                // 🖼️ Photo de profil
                \Filament\Infolists\Components\Section::make('Photo de profil')
                    ->schema([
                        ImageEntry::make('avatar')
                            ->label('Photo de profil')
                            ->getStateUsing(fn($record) => optional($record->getFirstMedia('avatar'))->getUrl())
                            ->hidden(fn($record) => !$record->hasMedia('avatar')),
                    ]),
            ]);
    }
}
