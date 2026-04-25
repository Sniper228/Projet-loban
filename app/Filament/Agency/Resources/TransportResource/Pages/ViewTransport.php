<?php

namespace App\Filament\Agency\Resources\TransportResource\Pages;

use App\Filament\Agency\Resources\TransportResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\InfoList\Components;
class ViewTransport extends ViewRecord
{
    protected static string $resource = TransportResource::class;



    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Section::make('Détails du Trajet')
                    ->columns(2)
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('reference')
                            ->label('Référence'),
                        \Filament\Infolists\Components\TextEntry::make('note')
                            ->label('Note'),
                        \Filament\Infolists\Components\TextEntry::make('status')
                            ->label('Statut')
                            ->badge(),

                        \Filament\Infolists\Components\TextEntry::make('customer.name')
                            ->label('Client'),
                        \Filament\Infolists\Components\TextEntry::make('pilote.full_name')
                            ->label('Porteur')
                            ->placeholder('Non assigné'),
                        \Filament\Infolists\Components\TextEntry::make('vehicleType.name')
                            ->label('Type de vehicule')
                            ->placeholder('Non précisé'),

                        \Filament\Infolists\Components\TextEntry::make('departure_address')
                            ->label('Adresse de Départ')
                            ->icon('heroicon-o-map-pin'),
                        \Filament\Infolists\Components\TextEntry::make('arrival_address')
                            ->label('Adresse d\'Arrivée')
                            ->icon('heroicon-o-map-pin'),
                            \Filament\Infolists\Components\TextEntry::make('distance')
                            ->label('Distance')
                            ->suffix('km'),

                        \Filament\Infolists\Components\TextEntry::make('floor')
                            ->label('Etages'),

                        \Filament\Infolists\Components\TextEntry::make('total_price')
                            ->label('Prix Total')
                            ->money('XOF'),


                        \Filament\Infolists\Components\TextEntry::make('assistance_count')
                            ->label("Nb d'Assistants"),
                    ]),

                \Filament\Infolists\Components\Section::make('Coordonnées Géographiques')
                    ->columns(4)
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('departure_latitute')
                            ->label('Lat. Départ'),
                        \Filament\Infolists\Components\TextEntry::make('departure_longitude')
                            ->label('Long. Départ'),
                        \Filament\Infolists\Components\TextEntry::make('arrival_latitute')
                            ->label('Lat. Arrivée'),
                        \Filament\Infolists\Components\TextEntry::make('arrival_longitude')
                            ->label('Long. Arrivée'),
                    ]),

      

            ]);
    }
    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
