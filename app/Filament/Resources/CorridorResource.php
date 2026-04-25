<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Corridor;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\CorridorResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CorridorResource\RelationManagers;

class CorridorResource extends Resource
{
    protected static ?string $model = Corridor::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('origin_country_id')
                    ->label('Pays')
                    ->relationship(
                        'originCountry',
                        'name',
                        fn(Builder $query) => $query->where('is_active', true)->orderBy('name')
                    )
                    ->preload()
                    ->native(false)
                    ->searchable()
                    ->validationMessages([
                        'required' => 'Le pays est obligatoire.',
                    ])
                    ->placeholder('Sélectionnez un pays d\'origine'),


                Forms\Components\TextInput::make('origin_city')
                    ->required()
                    ->maxLength(250),
                Select::make('destination_country_id')
                    ->label('Pays')
                    ->relationship(
                        'destinationCountry',
                        'name',
                        fn(Builder $query) => $query->where('is_active', true)->orderBy('name')
                    )
                    ->preload()
                    ->native(false)
                    ->searchable()
                    ->validationMessages([
                        'required' => 'Le pays est obligatoire.',
                    ])
                    ->placeholder('Sélectionnez un pays de destination'),

                Forms\Components\TextInput::make('destination_city')
                    ->required()
                    ->maxLength(250),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(250),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('origin_country_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('origin_city')
                    ->searchable(),
                Tables\Columns\TextColumn::make('destination_country_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('destination_city')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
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
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListCorridors::route('/'),
            'create' => Pages\CreateCorridor::route('/create'),
            'view' => Pages\ViewCorridor::route('/{record}'),
            'edit' => Pages\EditCorridor::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
