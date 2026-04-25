<?php

namespace App\Filament\Agency\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Enums\PaymentMethod;
use Filament\Resources\Resource;
use App\Models\WithdrawalRequest;
use App\Filament\Agency\Resources\WithdrawalRequestResource\Pages;

class WithdrawalRequestResource extends Resource
{
    protected static ?string $model = WithdrawalRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static bool $shouldRegisterNavigation = true;
    protected static ?string $modelLabel = 'Retrait';
    protected static ?string $tenantOwnershipRelationshipName = 'ownerable';
    public static function shouldSkipAuthorization(): bool
    {
        return true;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->label('Montant')

                    ->numeric(),

                Forms\Components\Select::make('payment_method')
                    ->native(false)
                    ->searchable()
                    ->label('Méthode de Paiement')
                    ->options(PaymentMethod::class)
                    ->required(),

                Forms\Components\Textarea::make('reason')
                    ->label('Raison / Motif')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('admin_comments')
                    ->columnSpanFull()->label("Commentaires de l'Administrateur"),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Montant')
                    ->numeric()
                       ->money('XOF')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('payment_method')->label('Méthode de Paiement'),
                Tables\Columns\TextColumn::make('approved_at')->label('Approuvée le')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')->label('Mise à jour le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),

                ])
            ])
            ->bulkActions([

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
            'index' => Pages\ListWithdrawalRequests::route('/'),
            'create' => Pages\CreateWithdrawalRequest::route('/create'),
            'view' => Pages\ViewWithdrawalRequest::route('/{record}'),
        ];
    }
}
