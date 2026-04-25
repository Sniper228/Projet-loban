<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverContractResource\Pages;
use App\Filament\Resources\DriverContractResource\RelationManagers;
use App\Models\DriverContract;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DriverContractResource extends Resource
{
    protected static ?string $model = DriverContract::class;

    protected static ?string $modelLabel = 'Contrat porteurs/entreprise';

    protected static ?string $navigationGroup = 'Partenaires & Gestion';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\Select::make('pilote_id')
                ->relationship('pilote', 'full_name')
                ->searchable()
                ->preload()
                ->required(),

            \Filament\Forms\Components\Select::make('company_id')
                ->preload()
                ->relationship('company', 'name')
                ->searchable()
                ->required(),

            \Filament\Forms\Components\DatePicker::make('start_date')->required(),

            \Filament\Forms\Components\Select::make('status')
                ->options([
                    'active' => 'Actif',
                    'terminated' => 'Terminé',
                    'suspended' => 'Suspendu',
                ])
                ->required(),

            \Filament\Forms\Components\Textarea::make('notes')
                ->label('Notes')
                ->nullable(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('pilote.code')->label('Porteur code')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('pilote.full_name')->label('Porteur')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('company.name')->label('Entreprise')->searchable(),
                \Filament\Tables\Columns\TextColumn::make('start_date')->date(),
                \Filament\Tables\Columns\TextColumn::make('end_date')->date()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'terminated',
                        'warning' => 'suspended',
                    ]),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Actif',
                        'terminated' => 'Terminé',
                        'suspended' => 'Suspendu',
                    ]),
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('terminate')
                        ->label('Résilier')
                        ->icon('heroicon-o-x-circle')
                        ->requiresConfirmation()
                        ->visible(fn($record) => $record->isActive())
                        ->action(fn($record) => $record->terminate('Résiliation via Filament')),
                    Tables\Actions\DeleteAction::make(),
                ])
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
            'create' => Pages\CreateDriverContract::route('/create'),
            'view' => Pages\ViewDriverContract::route('/{record}'),
            'edit' => Pages\EditDriverContract::route('/{record}/edit'),
        ];
    }
}
