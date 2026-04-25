<?php

namespace App\Filament\Resources;

use Filament\Tables;
use App\Models\Company;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Database\Eloquent\Builder;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use App\Filament\Resources\CompanyResource\Pages;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Toggle;
use App\Filament\Resources\CompanyResource\RelationManagers\UsersRelationManager;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationGroup = 'Partenaires & Gestion';

    protected static ?string $modelLabel = 'Compagnie partenaire';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations générales')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nom')
                                ->required()
                                ->maxLength(255)
                                ->unique(
                                    table: 'companies',
                                    column: 'name',
                                    modifyRuleUsing: function ($rule, $component) {
                                        $record = $component->getRecord();

                                        return $rule->ignore($record?->id);
                                    }
                                )
                                ->validationMessages([
                                    'required' => 'Le nom de la compagnie est obligatoire.',
                                    'unique' => 'Ce nom de compagnie existe déjà.',
                                    'max' => 'Le nom ne peut pas dépasser 255 caractères.',
                                ])
                                ->placeholder('Ex: Mon Entreprise')
                                ->columnSpanFull(),
                        ]),
                        SpatieMediaLibraryFileUpload::make('company_logo')
                            ->label('Company Logo')
                            ->collection('company_logo')
                            ->acceptedFileTypes(['image/*'])
                            ->image()
                            ->imageEditor()
                            ->maxSize(2048),

                    ])
                    ->collapsible(),

                Section::make('Coordonnées')
                    ->schema([
                        Repeater::make('contacts')
                            ->label('Contacts')
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('type')
                                        ->label('Type')
                                        ->options([
                                            'phone_mobile' => 'Téléphone Mobile',
                                            'phone_fixe' => 'Téléphone Fixe',
                                            'phone_bureau' => 'Téléphone Bureau',
                                            'fax' => 'Fax',
                                            'email' => 'Email',
                                            'whatsapp' => 'WhatsApp',
                                        ])
                                        ->default('phone_mobile')
                                        ->required()
                                        ->native(false)
                                        ->reactive(),

                                    PhoneInput::make('value')
                                        ->label('Numéro')
                                        ->countryStatePath('iso_code')
                                        ->inputNumberFormat(PhoneInputNumberType::E164)
                                        ->displayNumberFormat(PhoneInputNumberType::E164)
                                        ->focusNumberFormat(PhoneInputNumberType::E164)
                                        ->defaultCountry('TG')
                                        ->required()
                                        ->validationMessages([
                                            'required' => 'Le numéro est obligatoire.',
                                        ])
                                        ->visible(
                                            fn(Get $get): bool =>
                                            in_array($get('type'), ['phone_mobile', 'phone_fixe', 'phone_bureau', 'fax', 'whatsapp'])
                                        ),

                                    TextInput::make('value')
                                        ->label('Adresse Email')
                                        ->email()
                                        ->required()
                                        ->maxLength(255)
                                        ->validationMessages([
                                            'required' => 'L\'adresse email est obligatoire.',
                                            'email' => 'Veuillez saisir une adresse e-mail valide.',
                                            'max' => 'L\'adresse e-mail ne peut pas dépasser 255 caractères.',
                                        ])
                                        ->placeholder('Ex: contact@entreprise.com')
                                        ->visible(fn(Get $get): bool => $get('type') === 'email'),

                                    Hidden::make('iso_code'),

                                    TextInput::make('label')
                                        ->label('Libellé (optionnel)')
                                        ->maxLength(100)
                                        ->placeholder('Ex: Responsable commercial')
                                        ->columnSpanFull(),
                                ]),
                            ])
                            ->addActionLabel('Ajouter un contact')

                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state): ?string =>
                                isset($state['type'], $state['value'])
                                ? ($state['label'] ? $state['label'] . ': ' : '') . $state['value']
                                : 'Nouveau contact'
                            )
                            ->minItems(0)
                            ->maxItems(10)
                            ->defaultItems(1),

                    ])
                    ->collapsible(),

                Section::make('Localisation')
                    ->schema([
                        Grid::make(4)->schema([
                            Select::make('country_id')
                                ->label('Pays')
                                ->relationship(
                                    'country',
                                    'name',
                                    fn(Builder $query) => $query->where('is_active', true)->orderBy('name')
                                )
                                ->preload()
                                ->native(false)
                                ->searchable()
                                ->validationMessages([
                                    'required' => 'Le pays est obligatoire.',
                                ])
                                ->placeholder('Sélectionnez un pays'),

                            TextInput::make('address')
                                ->label('Adresse')
                                ->maxLength(255)
                                ->validationMessages([
                                    'max' => 'L\'adresse ne peut pas dépasser 255 caractères.',
                                ])
                                ->placeholder('Ex: 123 Rue de la Paix'),

                            TextInput::make('city')
                                ->label('Ville')
                                ->maxLength(255)
                                ->validationMessages([
                                    'max' => 'La ville ne peut pas dépasser 255 caractères.',
                                ])
                                ->placeholder('Ex: Paris'),

                            TextInput::make('state')
                                ->label('Région/État')
                                ->maxLength(255)
                                ->validationMessages([
                                    'max' => 'La région/état ne peut pas dépasser 255 caractères.',
                                ])
                                ->placeholder('Ex: Île-de-France'),
                            TextInput::make('commission_percentage')
                                ->label('Pourcentage')
                                ->maxLength(255)
                            ,
                        ]),
                    ])
                    ->collapsible(),

                Section::make('Documents Commerciaux Requis')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('business_registration_certificate')
                            ->label('Certificat d\'Immatriculation Commerciale')
                            ->collection('business_registration_certificate')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->required(),

                        SpatieMediaLibraryFileUpload::make('economic_operator_card')
                            ->label('Carte d\'Opérateur Économique')
                            ->collection('economic_operator_card')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120)
                            ->required(),

                        SpatieMediaLibraryFileUpload::make('responsible_person_identity')
                            ->label('Pièce d\'identité du Responsable')
                            ->collection('responsible_person_identity')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120)
                            ->multiple()
                            ->maxFiles(2)
                            ->required(),
                    ]),

                Section::make('Optional Business Documents')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('tax_registration_certificate')
                            ->label('Tax Registration Certificate')
                            ->collection('tax_registration_certificate')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120),

                        SpatieMediaLibraryFileUpload::make('vat_registration_certificate')
                            ->label('VAT Registration Certificate')
                            ->collection('vat_registration_certificate')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120),

                        SpatieMediaLibraryFileUpload::make('articles_of_incorporation')
                            ->label('Articles of Incorporation')
                            ->collection('articles_of_incorporation')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120),

                        SpatieMediaLibraryFileUpload::make('operating_license')
                            ->label('Operating License')
                            ->collection('operating_license')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120),
                    ]),


                Section::make('Informations Légales')
                    ->schema([
                        TextInput::make('business_registration_number')->label('Numéro d\'Immatriculation'),
                        TextInput::make('economic_operator_card_number')->label('Numéro de Carte d\'Opérateur Économique'),
                        TextInput::make('tax_identification_number')->label('Numéro d\'Identification Fiscale'),
                        TextInput::make('vat_number')->label('Numéro de TVA'),

                        Select::make('legal_form')
                            ->native(false)
                            ->label('Forme Juridique')
                            ->options([
                                'sole_proprietorship' => 'Entreprise Individuelle',
                                'partnership' => 'Société en Nom Collectif (SNC)',
                                'corporation' => 'Société Anonyme (SA)',
                                'limited_company' => 'Société à Responsabilité Limitée (SARL)',
                                'cooperative' => 'Coopérative',
                                'other' => 'Autre',
                            ]),
                    ])
                    ->columns(2),

                Section::make('Dates d\'Expiration')
                    ->schema([
                        DatePicker::make('economic_operator_card_expiry_date')
                            ->label('Expiration de la Carte d\'Opérateur Économique'),
                        DatePicker::make('responsible_person_identity_expiry_date')
                            ->label('Expiration de la Pièce d\'identité du Responsable'),
                    ])
                    ->columns(2),

                Toggle::make('main')
                    ->label('Principale')
                    ->default(false),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'suspended' => 'Suspended',
                        'documents_incomplete' => 'Documents Incomplete',
                    ])
                    ->native(false)
                    ->default('pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\IconColumn::make('main')
                    ->label('Principale')
                    ->boolean(),
                SpatieMediaLibraryImageColumn::make('company_logo')
                    ->collection('company_logo')
                    ->circular(),

                TextColumn::make('name')
                    ->weight(\Filament\Support\Enums\FontWeight::Light)
                    ->label('Nom de la compagnie')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->searchable()
                    ->badge(),
                TextColumn::make('city')
                    ->label('Ville')
                    ->searchable(),


                Tables\Columns\IconColumn::make('has_expired_documents')
                    ->label('Documents expirés')
                    ->boolean()
                    ->getStateUsing(fn($record) => $record->hasExpiredBusinessDocuments())
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),
                SelectColumn::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'suspended' => 'Suspended',
                        'documents_incomplete' => 'Documents Incomplete',
                    ]),
                TextColumn::make('created_at')
                    ->label('Date de création')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Dernière modification')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('Supprimée le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            UsersRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'view' => Pages\ViewCompany::route('/{record}'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
