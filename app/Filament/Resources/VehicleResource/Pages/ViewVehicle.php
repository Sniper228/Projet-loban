<?php

namespace App\Filament\Resources\VehicleResource\Pages;

use Filament\Actions;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\VehicleResource;

class ViewVehicle extends ViewRecord
{
    protected static string $resource = VehicleResource::class;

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
                \Filament\Infolists\Components\Section::make('Informations sur le véhicule')
                    ->schema([
                        \Filament\Infolists\Components\Grid::make(2)->schema([
                            \Filament\Infolists\Components\TextEntry::make('company.name')
                                ->label('Compagnie'),

                            \Filament\Infolists\Components\TextEntry::make('vehicleType.name')
                                ->label('Type de véhicule'),
                            \Filament\Infolists\Components\TextEntry::make('capacity')
                                ->label('Capacité'),
                            \Filament\Infolists\Components\TextEntry::make('brand')
                                ->label('Marque'),
                            \Filament\Infolists\Components\TextEntry::make('model')
                                ->label('Modèle'),
                            \Filament\Infolists\Components\TextEntry::make('registration_number')
                                ->label('Plaque'),
                            \Filament\Infolists\Components\TextEntry::make('type')
                                ->label('Type'),
                            \Filament\Infolists\Components\TextEntry::make('year')
                                ->label('Année'),
                            \Filament\Infolists\Components\TextEntry::make('mileage')
                                ->label('Kilométrage'),
                            \Filament\Infolists\Components\TextEntry::make('color')
                                ->label('Couleur'),
                        ])
                    ])
                    ->columns(2)
                    ->collapsible(),

                \Filament\Infolists\Components\Section::make('Documents réquis')
                    ->schema([

                        \Filament\Infolists\Components\ViewEntry::make('vehicle_registration')->label('Vehicle registration (carte grise)')
                            ->view('infolists.components.document-entry'),
                        \Filament\Infolists\Components\ViewEntry::make('insurance_certificate')->label('Attestation d\'assurance')
                            ->view('infolists.components.document-entry'),
                    ])
            ]);
    }
}
