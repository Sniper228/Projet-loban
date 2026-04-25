<?php

namespace App\Filament\Agency\Resources;

use App\Filament\Agency\Resources\AgencyVehicleSettingResource\Pages;
use App\Models\AgencyVehicleSetting;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AgencyVehicleSettingResource extends Resource
{
    protected static ?string $model = AgencyVehicleSetting::class;

    protected static ?string $navigationGroup = 'Paramètres';

    protected static ?string $modelLabel = 'Catégorie de vehicule';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('vehicle_type_id')
                    ->preload()
                    ->label('Type de véhicule')
                    ->native(false)
                    ->reactive()
                    ->searchable()
                    ->relationship(
                        name: 'vehicleType',
                        titleAttribute: 'name',
                    )
                    ->required()
                    ->unique(
                        table: 'agency_vehicle_settings',
                        column: 'vehicle_type_id',
                        modifyRuleUsing: function ($rule, $component) {
                            $companyId = Filament::getTenant()->id;
                            $record = $component->getRecord();

                            return $rule
                                ->where('company_id', $companyId)
                                ->ignore($record?->id);
                        }
                    )
                    ->validationMessages([
                        'required' => 'Le type de véhicule est obligatoire.',
                        'exists' => 'Le type de véhicule sélectionné n\'existe pas.',
                        'unique' => 'Ce type de véhicule est déjà configuré pour votre agence.',
                    ])
                    ->placeholder('Sélectionnez un type de véhicule')
                    ->helperText('Choisissez le type de véhicule à configurer pour votre agence'),

                Forms\Components\TextInput::make('custom_base_price')
                    ->label('Prix de base personnalisé')
                    ->numeric()
                    ->default(null)
                    ->nullable()
                    ->rules([
                        'nullable',
                        'numeric',
                        'min:0',
                        'max:999999.99'
                    ])
                    ->validationMessages([
                        'numeric' => 'Le prix doit être un nombre valide.',
                        'min' => 'Le prix ne peut pas être négatif.',
                        'max' => 'Le prix ne peut pas dépasser 999 999,99.',
                    ])
                    ->placeholder('Ex: 150.00')
                    ->helperText('Laissez vide pour utiliser le prix par défaut du type de véhicule')
                    ->prefix('Fr')
                    ->step(25)
                    ->minValue(0)
                    ->maxValue(999999),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('vehicleType.name')
                    ->label('Type de véhicule')
                    ->sortable(),
                Tables\Columns\TextColumn::make('custom_base_price')
                    ->label('Prix de base')
                    ->numeric()
                    ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])->defaultSort('created_at', 'desc')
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAgencyVehicleSettings::route('/'),
            'create' => Pages\CreateAgencyVehicleSetting::route('/create'),
            'view' => Pages\ViewAgencyVehicleSetting::route('/{record}'),
            'edit' => Pages\EditAgencyVehicleSetting::route('/{record}/edit'),
        ];
    }
}
