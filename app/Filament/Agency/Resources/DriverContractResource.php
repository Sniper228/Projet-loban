<?php

namespace App\Filament\Agency\Resources;

use App\Filament\Agency\Resources\DriverContractResource\Pages;
use App\Filament\Agency\Resources\DriverContractResource\RelationManagers;
use App\Models\DriverContract;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class DriverContractResource extends Resource
{
    protected static ?string $model = DriverContract::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    
    protected static ?string $navigationGroup = 'Gestion des resources';
    
    protected static ?string $modelLabel = 'Contrat de porteur';
    
    protected static ?string $pluralModelLabel = 'Contrats de porteurs';


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('pilote.avatar')
                ->collection('avatar')
                ->label('Photo')
                ->circular(),
                Tables\Columns\TextColumn::make('pilote.code')
                    ->label('Code Pilote')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pilote.full_name')
                    ->label('Nom du Pilote')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pilote.email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pilote.phone')
                    ->label('Téléphone')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Date de début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Date de fin')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'terminated' => 'danger',
                        'suspended' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Actif',
                        'terminated' => 'Terminé',
                        'suspended' => 'Suspendu',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'terminated' => 'Terminé',
                        'suspended' => 'Suspendu',
                    ])
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('start_date', 'desc');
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
            'index' => Pages\ListDriverContracts::route('/'),
            'view' => Pages\ViewDriverContract::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        $company = Filament::getTenant();
        if ($company) {
            $query->where('company_id', $company->id)
                ->where('status', 'active')
                ->whereNull('end_date');
        }
        
        return $query;
    }
}
