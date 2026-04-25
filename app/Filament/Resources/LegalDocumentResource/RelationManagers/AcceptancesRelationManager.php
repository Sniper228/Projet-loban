<?php

namespace App\Filament\Resources\LegalDocumentResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcceptancesRelationManager extends RelationManager
{
    protected static string $relationship = 'acceptances';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('accepted_at')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('accepted_at')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('accepted_at')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('Nom'),
                Tables\Columns\TextColumn::make('user.phone')->label('Téléphone'),
                Tables\Columns\TextColumn::make('accepted_at'),
                Tables\Columns\TextColumn::make('ip_address'),
                Tables\Columns\TextColumn::make('user.tenants.society_name')->badge(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
              //  Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
