<?php

namespace App\Filament\Resources\ActivityResource\Pages;

use Filament\Actions;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use App\Filament\Resources\ActivityResource;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;

class ViewActivity extends ViewRecord
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
public function infolist(Infolist $infolist): Infolist
{
    return $infolist
        ->schema([
            Section::make('Informations générales')
                ->schema([
                    TextEntry::make('log_name')
                        ->label('Nom du log'),
                    TextEntry::make('description')
                        ->label('Description'),
                    TextEntry::make('event')
                        ->label('Événement'),
                    TextEntry::make('created_at')
                        ->label('Date')
                        ->dateTime(),
                ])
                ->columns(2),

            Section::make('Détails')
                ->schema([
                    TextEntry::make('subject_type')
                        ->label('Type de sujet')
                        ->getStateUsing(fn ($record) => $record->subject_type ? class_basename($record->subject_type) : 'N/A'),
                    TextEntry::make('subject_id')
                        ->label('ID du sujet'),
                    TextEntry::make('causer_type')
                        ->label('Type d\'auteur')
                        ->getStateUsing(fn ($record) => $record->causer_type ? class_basename($record->causer_type) : 'Système'),
                    TextEntry::make('causer_id')
                        ->label('ID de l\'auteur'),
                ])
                ->columns(2),

            Section::make('Propriétés')
                ->schema([
                    TextEntry::make('properties_json')
                        ->label('Données JSON')
                        ->getStateUsing(function ($record) {
                            if ($record->properties) {
                                return json_encode($record->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                            }
                            return 'Aucune donnée';
                        })
                        ->copyable()
                        ->columnSpanFull(),
                ]),
        ]);
}
}
