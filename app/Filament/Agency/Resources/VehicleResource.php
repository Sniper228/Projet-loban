<?php

namespace App\Filament\Agency\Resources;

use Filament\Tables;
use App\Models\Vehicle;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use App\Filament\Agency\Resources\VehicleResource\Pages;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use App\Filament\Agency\Resources\VehicleResource\RelationManagers\AssignmentsRelationManager;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $modelLabel = 'Véhicule';

    protected static ?string $navigationGroup = 'Gestion des resources';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informations sur le véhicule')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('vehicle_type_id')
                                ->label('Type de véhicule')
                                ->relationship('vehicleType', 'name')
                                ->required()
                                ->preload()
                                ->native(false)
                                ->searchable(),

                            TextInput::make('capacity')
                                ->label('Capacité')
                                ->required()
                                ->numeric(),
                            TextInput::make('brand')->label('Marque')
                                ->required()
                                ->maxLength(191),
                            TextInput::make('model')->label('Modèle')
                                ->required()
                                ->maxLength(191),
                            TextInput::make('registration_number')->unique(ignoreRecord: true)->label('Plaque')
                                ->validationMessages([
                                    'unique' => ':attribute existe déja',
                                ])
                                ->required()
                                ->maxLength(191),
                            TextInput::make('type')->label('Type')
                                ->required()
                                ->maxLength(191),
                            TextInput::make('year')->label('Année')
                                ->required()
                                ->rules(['digits:4'])
                                ->numeric()->validationMessages([
                                        'digits' => ':attribute doit être 4 chiffres',
                                    ])->length(4),
                            TextInput::make('mileage')->label('Kilométrage')
                                ->numeric(),
                            TextInput::make('color')->label('Couleur')
                                ->maxLength(191),
                        ]),
                    ])
                    ->columns(2)
                    ->collapsible(),
                Section::make('Documents réquis')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('vehicle_registration')
                            ->label('Carte Grise')
                            ->collection('vehicle_registration')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120),

                        SpatieMediaLibraryFileUpload::make('insurance_certificate')
                            ->label('certificat d\'assurance')
                            ->collection('insurance_certificate')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(5120),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vehicleType.name')->label('Type de véhicule')
                    ->sortable(),
                Tables\Columns\TextColumn::make('capacity')->label('Capacité')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('brand')->label('Marque')
                    ->searchable(),
                Tables\Columns\TextColumn::make('model')->label('Modèle')
                    ->searchable(),
                Tables\Columns\TextColumn::make('registration_number')->label('Plaque')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')->label('Année')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('color')->label('Couleur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mileage')->label('Kilométrage')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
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
            AssignmentsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'view' => Pages\ViewVehicle::route('/{record}'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
