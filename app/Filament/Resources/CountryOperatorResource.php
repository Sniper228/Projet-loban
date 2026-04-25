<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\CountryOperator;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CountryOperatorResource\Pages;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use App\Filament\Resources\CountryOperatorResource\RelationManagers;

class CountryOperatorResource extends Resource
{
    protected static ?string $model = CountryOperator::class;

    protected static ?string $navigationGroup = 'Paramètres';
    protected static ?string $label = 'Association Pays-Opérateur';
    protected static ?string $pluralLabel = 'Associations Pays-Opérateurs';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('country_id')
                ->label('Pays')
                ->relationship('country', 'name')
                ->preload()
                ->required()
                ->native(false)
                ->searchable()
                ->columnSpan(1),

            Forms\Components\Select::make('payment_operator_id')
                ->label('Opérateur de Paiement')
                ->relationship('paymentOperator', 'name')
                ->preload()
                ->required()
                ->native(false)
                ->searchable()
                ->columnSpan(1),

            Forms\Components\Toggle::make('is_active')
                ->label('Actif')
                ->default(true)
                ->columnSpan(2),

            Forms\Components\Section::make('Configuration Spécifique')
                ->schema([
                    Forms\Components\KeyValue::make('specific_config')
                        ->label('Configuration')
                        ->keyLabel('Paramètre')
                        ->valueLabel('Valeur')
                        ->columnSpanFull(),
                ])
                ->collapsible()
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('country.name')
                    ->label('Pays')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('country.code')
                    ->label('Code Pays')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('paymentOperator.name')
                    ->label('Opérateur')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('paymentOperator.code')
                    ->label('Code Opérateur')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country_id')
                    ->label('Pays')
                    ->relationship('country', 'name'),

                Tables\Filters\SelectFilter::make('payment_operator_id')
                    ->label('Opérateur')
                    ->relationship('paymentOperator', 'name'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut')
                    ->boolean(),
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
            'index' => Pages\ListCountryOperators::route('/'),
            'create' => Pages\CreateCountryOperator::route('/create'),
            'edit' => Pages\EditCountryOperator::route('/{record}/edit'),
        ];
    }
}
