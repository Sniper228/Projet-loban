<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TariffRuleResource\Pages;
use App\Filament\Resources\TariffRuleResource\RelationManagers;
use App\Models\TariffRule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TariffRuleResource extends Resource
{
    protected static ?string $model = TariffRule::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('corridor_id')
                    ->label('Corridor')
                    ->relationship('corridor', 'name')
                    ->required(),

                Forms\Components\TextInput::make('min_weight')
                    ->label('Poids minimum (kg)')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('max_weight')
                    ->label('Poids maximum (kg)')
                    ->numeric()
                    ->nullable(),

                Forms\Components\TextInput::make('price_per_kg')
                    ->label('Prix par kg')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('base_price')
                    ->label('Prix de base')
                    ->numeric()
                    ->nullable(),

                Forms\Components\TextInput::make('extra_fee')
                    ->label('Frais supplémentaires')
                    ->numeric()
                    ->nullable(),

                Forms\Components\Toggle::make('is_return_rate')
                    ->label('Tarif pour retour ?')
                    ->helperText("Cochez si la règle concerne un trajet de retour.")
                    ->default(false),

                // Forms\Components\Toggle::make('is_active')
                //     ->label('Actif ?')
                //     ->default(true),
            ])
            ->columns(2);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('corridor_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('min_weight')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('max_weight')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price_per_ton')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_return_rate')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
              //  Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                    // Tables\Actions\ForceDeleteBulkAction::make(),
                    // Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListTariffRules::route('/'),
            'create' => Pages\CreateTariffRule::route('/create'),
            'view' => Pages\ViewTariffRule::route('/{record}'),
            'edit' => Pages\EditTariffRule::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            // ->withoutGlobalScopes([
            //     SoftDeletingScope::class,
            // ])
            ;
    }
}
