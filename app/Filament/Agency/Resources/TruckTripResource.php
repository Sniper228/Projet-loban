<?php

namespace App\Filament\Agency\Resources;

use App\Filament\Agency\Resources\TruckTripResource\Pages;
use App\Filament\Agency\Resources\TruckTripResource\RelationManagers;
use App\Models\TruckTrip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TruckTripResource extends Resource
{
    protected static ?string $model = TruckTrip::class;

    protected static ?string $navigationGroup = 'Corridors';
    protected static ?string $modelLabel = 'Voyage camion';
    protected static ?string $pluralModelLabel = 'Voyages camion';
    protected static ?string $navigationLabel = 'Voyages camion';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Select::make('corridor_id')
                    ->label('Corridor')
                    ->relationship(
                        'corridor',
                        'name',
                        //  fn(Builder $query) => $query->where('is_active', true)->orderBy('name')
                    )
                    ->preload()
                    ->native(false)
                    ->searchable()
                    ->validationMessages([
                        'required' => 'Le corridor est obligatoire.',
                    ])
                    ->placeholder('Sélectionnez un corridor.'),

                \Filament\Forms\Components\Select::make('vehicle_id')
                    ->relationship('vehicle', 'registration_number')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\DateTimePicker::make('departure_date')
                    ->required(),
                Forms\Components\DateTimePicker::make('arrival_date'),
                Forms\Components\TextInput::make('total_capacity_kg')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('available_capacity_kg')
                    ->required()
                    ->numeric(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('corridor.name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle.registration_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('departure_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('arrival_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_capacity_kg')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('available_capacity_kg')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_return_trip')
                    ->boolean(),
                Tables\Columns\TextColumn::make('status'),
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
            'index' => Pages\ListTruckTrips::route('/'),
            'create' => Pages\CreateTruckTrip::route('/create'),
            'view' => Pages\ViewTruckTrip::route('/{record}'),
            'edit' => Pages\EditTruckTrip::route('/{record}/edit'),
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
