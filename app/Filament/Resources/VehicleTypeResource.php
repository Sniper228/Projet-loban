<?php

namespace App\Filament\Resources;

use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use App\Models\VehicleType;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\VehicleTypeResource\Pages;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class VehicleTypeResource extends Resource
{
    protected static ?string $model = VehicleType::class;
    protected static ?string $navigationGroup = 'Paramètres';
    protected static ?string $modelLabel = 'Type de vehicule';

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                Section::make('Informations du type de véhicule')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nom')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('description')
                                ->label('Description')
                                ->required()
                                ->maxLength(255),
                        ]),
                        SpatieMediaLibraryFileUpload::make('icon')
                            ->label('Icône')
                            ->collection('icon')
                            ->acceptedFileTypes(['image/*'])
                            ->image()
                            ->imageEditor()
                            ->maxSize(2048),

                    ])
                    ->collapsible(),

                Section::make('Statut')
                    ->schema([
                        Toggle::make('status')
                            ->label('Statut actif')
                            ->inline(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([

                SpatieMediaLibraryImageColumn::make('icon')
                    ->collection('icon'),
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->searchable(),

                IconColumn::make('status')
                    ->label('Etat')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicleTypes::route('/'),
            'create' => Pages\CreateVehicleType::route('/create'),
            'view' => Pages\ViewVehicleType::route('/{record}'),
            'edit' => Pages\EditVehicleType::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
