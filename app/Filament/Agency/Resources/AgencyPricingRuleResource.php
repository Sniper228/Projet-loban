<?php

namespace App\Filament\Agency\Resources;

use App\Enums\ValueTypeStatus;
use App\Filament\Agency\Resources\AgencyPricingRuleResource\Pages;
use App\Models\AgencyPricingRule;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AgencyPricingRuleResource extends Resource
{
    protected static ?string $model = AgencyPricingRule::class;

    protected static ?string $navigationGroup = 'Paramètres';

    protected static ?string $modelLabel = 'Règles tarifaire';

    protected static bool $shouldSkipAuthorization = true;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('vehicle_type_id')
                    ->label('Type de véhicule')
                    ->preload()
                    ->reactive()
                    ->searchable()
                    ->relationship(
                        name: 'vehicleType',
                        titleAttribute: 'name',
                        modifyQueryUsing: function ($query) {
                            $companyId = Filament::getTenant()->id;

                            return $query->whereIn('id', function ($subQuery) use ($companyId) {
                                $subQuery->select('vehicle_type_id')
                                    ->from('agency_vehicle_settings')
                                    ->where('company_id', $companyId);
                            });
                        }
                    )
                    ->required(),

                Forms\Components\Select::make('pricing_rule_template_id')
                    ->label('Modèle de règle de prix')
                    ->preload()
                    ->reactive()
                    ->searchable()
                    ->relationship(
                        name: 'pricingRuleTemplate',
                        titleAttribute: 'label',
                    )
                    ->required()
                    ->unique(
                        table: 'agency_pricing_rules',
                        column: 'pricing_rule_template_id',
                        modifyRuleUsing: function ($rule, $component) {
                            $companyId = Filament::getTenant()->id;
                            $record = $component->getRecord();
                            $livewire = $component->getLivewire();
                            $vehicleTypeId = data_get($livewire->data, 'vehicle_type_id');

                            return $rule
                                ->where('company_id', $companyId)
                                ->where('vehicle_type_id', $vehicleTypeId)
                                ->ignore($record?->id);
                        }
                    )
                    ->validationMessages([
                        'unique' => 'Ce modèle de règle est déjà utilisé pour ce type de véhicule.',
                    ]),

                Forms\Components\Select::make('value_type')
                    ->label('Type de valeur')
                    ->native(false)
                    ->searchable()
                    ->options(ValueTypeStatus::class)
                    ->required(),

                Forms\Components\TextInput::make('value')
                    ->label('Valeur')
                    ->numeric()
                    ->required(),

            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('pricingRuleTemplate.label')->label(label: 'Modèle de prix')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('value')
                    ->label('Valeur')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('value_type')->label('Type de valeur'),

                Tables\Columns\TextColumn::make('vehicleType.name')->label('Type de véhicule')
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
            'index' => Pages\ListAgencyPricingRules::route('/'),
            'create' => Pages\CreateAgencyPricingRule::route('/create'),
            'view' => Pages\ViewAgencyPricingRule::route('/{record}'),
            'edit' => Pages\EditAgencyPricingRule::route('/{record}/edit'),
        ];
    }
}
