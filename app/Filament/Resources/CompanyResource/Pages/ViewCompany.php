<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use Filament\Actions;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\Section;
use App\Filament\Resources\CompanyResource;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;

class ViewCompany extends ViewRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
    public  function infolist(Infolist $infolist): Infolist
{
    return $infolist
        ->schema([
            Section::make('Informations générales')
                ->schema([
                    TextEntry::make('name')
                        ->label('Nom')
                        ->weight(FontWeight::Bold)
                        ->size(TextEntrySize::Large),

                    SpatieMediaLibraryImageEntry::make('company_logo')
                        ->label('Logo de la compagnie')
                        ->collection('company_logo')
                        ->height(100)
                        ->width(200),
                ])
                ->columns(2),

            Section::make('Coordonnées')
                ->schema([
                    RepeatableEntry::make('contacts')
                        ->label('Contacts')
                        ->schema([
                            TextEntry::make('type')
                                ->label('Type')
                                ->badge()
                                ->formatStateUsing(fn ($state) => match($state) {
                                    'phone_mobile' => 'Téléphone Mobile',
                                    'phone_fixe' => 'Téléphone Fixe',
                                    'phone_bureau' => 'Téléphone Bureau',
                                    'fax' => 'Fax',
                                    'email' => 'Email',
                                    'whatsapp' => 'WhatsApp',
                                    default => $state,
                                })
                                ->color(fn ($state) => match($state) {
                                    'email' => 'info',
                                    'whatsapp' => 'success',
                                    default => 'primary',
                                }),

                            TextEntry::make('value')
                                ->label('Contact')
                                ->copyable()
                                ->copyMessage('Contact copié!'),

                            TextEntry::make('label')
                                ->label('Libellé')
                                ->placeholder('Non spécifié'),
                        ])
                        ->columns(3)
                        ->contained(false),
                ]),

            Section::make('Localisation')
                ->schema([
                    TextEntry::make('country.name')
                        ->label('Pays')
                        ->badge()
                        ->color('primary'),

                    TextEntry::make('address')
                        ->label('Adresse')
                        ->placeholder('Non spécifiée'),

                    TextEntry::make('city')
                        ->label('Ville')
                        ->placeholder('Non spécifiée'),

                    TextEntry::make('state')
                        ->label('Région/État')
                        ->placeholder('Non spécifiée'),
                ])
                ->columns(2),

            Section::make('Documents obligatoires')
                ->schema([
                    SpatieMediaLibraryImageEntry::make('business_registration_certificate')
                        ->label('Certificat d\'enregistrement')
                        ->collection('business_registration_certificate')
                        ->visibility('private'),

                    SpatieMediaLibraryImageEntry::make('economic_operator_card')
                        ->label('Carte d\'opérateur économique')
                        ->collection('economic_operator_card')
                        ->visibility('private'),

                    SpatieMediaLibraryImageEntry::make('responsible_person_identity')
                        ->label('Identité personne responsable')
                        ->collection('responsible_person_identity')
                        ->visibility('private'),
                ])
                ->columns(1),

            Section::make('Documents optionnels')
                ->schema([
                    SpatieMediaLibraryImageEntry::make('tax_registration_certificate')
                        ->label('Certificat d\'enregistrement fiscal')
                        ->collection('tax_registration_certificate')
                        ->visibility('private'),

                    SpatieMediaLibraryImageEntry::make('vat_registration_certificate')
                        ->label('Certificat d\'enregistrement TVA')
                        ->collection('vat_registration_certificate')
                        ->visibility('private'),

                    SpatieMediaLibraryImageEntry::make('articles_of_incorporation')
                        ->label('Statuts constitutifs')
                        ->collection('articles_of_incorporation')
                        ->visibility('private'),

                    SpatieMediaLibraryImageEntry::make('operating_license')
                        ->label('Licence d\'exploitation')
                        ->collection('operating_license')
                        ->visibility('private'),
                ])
                ->columns(2),

            Section::make('Informations légales')
                ->schema([
                    TextEntry::make('business_registration_number')
                        ->label('Numéro d\'enregistrement')
                        ->placeholder('Non spécifié')
                        ->copyable(),

                    TextEntry::make('economic_operator_card_number')
                        ->label('Numéro carte opérateur économique')
                        ->placeholder('Non spécifié')
                        ->copyable(),

                    TextEntry::make('tax_identification_number')
                        ->label('Numéro d\'identification fiscale')
                        ->placeholder('Non spécifié')
                        ->copyable(),

                    TextEntry::make('vat_number')
                        ->label('Numéro TVA')
                        ->placeholder('Non spécifié')
                        ->copyable(),

                    TextEntry::make('legal_form')
                        ->label('Forme juridique')
                        ->badge()
                        ->formatStateUsing(fn ($state) => match($state) {
                            'sole_proprietorship' => 'Entreprise individuelle',
                            'partnership' => 'Partenariat',
                            'corporation' => 'Société par actions',
                            'limited_company' => 'Société à responsabilité limitée',
                            'cooperative' => 'Coopérative',
                            'other' => 'Autre',
                            default => $state,
                        })
                        ->color('info'),
                ])
                ->columns(2),

            Section::make('Dates d\'expiration')
                ->schema([
                    TextEntry::make('economic_operator_card_expiry_date')
                        ->label('Expiration carte opérateur économique')
                        ->date()
                        ->badge()
                        ->color(fn ($record) => $record->isEconomicOperatorCardExpired() ? 'danger' : 'success')
                        ->formatStateUsing(fn ($state, $record) =>
                            $state ? $state->format('d/m/Y') . ($record->isEconomicOperatorCardExpired() ? ' (Expiré)' : '') : 'Non définie'
                        ),

                    TextEntry::make('responsible_person_identity_expiry_date')
                        ->label('Expiration identité personne responsable')
                        ->date()
                        ->badge()
                        ->color(fn ($record) => $record->isResponsiblePersonIdentityExpired() ? 'danger' : 'success')
                        ->formatStateUsing(fn ($state, $record) =>
                            $state ? $state->format('d/m/Y') . ($record->isResponsiblePersonIdentityExpired() ? ' (Expiré)' : '') : 'Non définie'
                        ),
                ])
                ->columns(2),

            Section::make('Statut et état des documents')
                ->schema([
                    TextEntry::make('status')
                        ->label('Statut')
                        ->badge()
                        ->formatStateUsing(fn ($state) => match($state) {
                            'pending' => 'En attente',
                            'approved' => 'Approuvé',
                            'rejected' => 'Rejeté',
                            'suspended' => 'Suspendu',
                            'documents_incomplete' => 'Documents incomplets',
                            default => $state,
                        })
                        ->color(fn ($state) => match($state) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'suspended' => 'warning',
                            'documents_incomplete' => 'warning',
                            'pending' => 'info',
                            default => 'gray',
                        }),

                    TextEntry::make('has_expired_documents')
                        ->label('Documents expirés')
                        ->getStateUsing(fn ($record) => $record->hasExpiredBusinessDocuments())
                        ->badge()
                        ->formatStateUsing(fn ($state) => $state ? 'Oui' : 'Non')
                        ->color(fn ($state) => $state ? 'danger' : 'success')
                        ->icon(fn ($state) => $state ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-check-circle'),
                ])
                ->columns(2),

            Section::make('Timestamps')
                ->schema([
                    TextEntry::make('created_at')
                        ->label('Créé le')
                        ->dateTime(),

                    TextEntry::make('updated_at')
                        ->label('Modifié le')
                        ->dateTime(),
                ])
                ->columns(2)
                ->collapsible()
                ->collapsed(),
        ]);
}
}
