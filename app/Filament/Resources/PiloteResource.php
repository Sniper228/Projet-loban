<?php

namespace App\Filament\Resources;

use Filament\Tables;
use App\Models\Pilote;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use App\Filament\Resources\PiloteResource\Pages;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class PiloteResource extends Resource
{
    protected static ?string $model = Pilote::class;

    protected static ?string $modelLabel = 'Porteur';

    protected static ?string $navigationGroup = 'Partenaires & Gestion';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make()
                    ->schema([
                        Group::make()
                            ->schema([
                                Section::make('Informations personnelles')
                                    ->schema([
                                        TextInput::make('full_name')
                                            ->label('Nom complet')
                                            ->required()
                                            ->maxLength(255),

                                        TextInput::make('email')
                                            ->label('Adresse e-mail')
                                            ->email()
                                            ->required()
                                            ->maxLength(255),

                                        PhoneInput::make('phone')
                                            ->inputNumberFormat(PhoneInputNumberType::E164)
                                            ->displayNumberFormat(PhoneInputNumberType::E164)
                                            ->focusNumberFormat(PhoneInputNumberType::E164)
                                            ->defaultCountry('TG')
                                            ->label('Téléphone')
                                            ->required()
                                            ->unique(Pilote::class, 'phone', ignoreRecord: true)
                                            ->validationMessages([
                                                'unique' => 'Ce numéro de téléphone est déjà utilisé.',
                                            ]),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make('Attributions')
                                    ->schema([
                                      
                                        Select::make('user_id')
                                            ->label('Utilisateur lié')
                                            ->relationship('user', 'name')
                                            ->preload()
                                            ->required()
                                            ->native(false)
                                            ->searchable(),

                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make('Documents réquis')
                                    ->schema([
                                        SpatieMediaLibraryFileUpload::make('identity_document')
                                            ->label('Pièce d\'identité')
                                            ->collection('identity_document')
                                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                                            ->maxSize(5120)
                                            ->required(),

                                        SpatieMediaLibraryFileUpload::make('driving_license')
                                            ->label('Permis de conduire')
                                            ->collection('driving_license')
                                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                                            ->maxSize(5120)
                                            ->multiple()
                                            ->maxFiles(2)
                                        ,

                                        SpatieMediaLibraryFileUpload::make('vehicle_registration')
                                            ->label('Carte grise / Immatriculation du véhicule')
                                            ->collection('vehicle_registration')
                                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                                            ->maxSize(5120),

                                        SpatieMediaLibraryFileUpload::make('insurance_certificate')
                                            ->label('Certificat d\'assurance')
                                            ->collection('insurance_certificate')
                                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                                            ->maxSize(5120),
                                    ]),

                            ]),

                        Group::make()
                            ->schema([
                                Section::make('Photo de profil')
                                    ->schema([

                                        SpatieMediaLibraryFileUpload::make('avatar')
                                            ->label('Photo de profil')
                                            ->collection('avatar')
                                            ->acceptedFileTypes(['image/*'])
                                            ->image()
                                            ->imageCropAspectRatio('1:1')
                                            ->imagePreviewHeight('250')
                                            ->imageEditor()
                                            ->maxSize(2048),
                                    ])
                                    ->collapsible(),
                            ])
                            ->columnSpan(1),

                    ])
                    ->columns(2),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->copyable()
                    ->searchable(),
                \Filament\Tables\Columns\SpatieMediaLibraryImageColumn::make('avatar')
                    ->collection('avatar')
                    ->label('Photo')
                    ->circular(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom Complet')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company.name')
                    ->label('Entreprise')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Utilisateur lié')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->label('Supprimé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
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
            //
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPilotes::route('/'),
            'create' => Pages\CreatePilote::route('/create'),
            'view' => Pages\ViewPilote::route('/{record}'),
            'edit' => Pages\EditPilote::route('/{record}/edit'),
        ];
    }
}
