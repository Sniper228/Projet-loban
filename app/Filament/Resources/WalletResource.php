<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Pilote;
use App\Models\Wallet;
use App\Models\Company;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Rules\UniqueWalletOwner;
use Filament\Resources\Resource;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\MorphToSelect;
use App\Filament\Resources\WalletResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WalletResource extends Resource
{
    protected static ?string $model = Wallet::class;
    protected static ?string $navigationGroup = 'Comptes & Transactions';
    protected static ?string $modelLabel = 'Porte feuille';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                MorphToSelect::make('ownerable')
                    ->label('Attribuer à')
                    ->required()
                    ->types([
                        MorphToSelect\Type::make(Company::class)->titleAttribute('name')->label('Agence'),
                        MorphToSelect\Type::make(Pilote::class)->titleAttribute('full_name')->label('Pilote'),
                        MorphToSelect\Type::make(User::class)->titleAttribute('name')->label('Utilisateur'),
                    ])
                    ->searchable()
                    ->disabled(fn($context) => $context === 'edit')
                    ->preload()
                    ->native(false),

                Forms\Components\TextInput::make('balance')
                    ->label('Solde')
                    ->required()
                    ->numeric()
                    ->default(0),
            ])->columns(1);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('ownerable.name')
                    ->label('Propriétaire')
                    ->description(fn($record) => class_basename($record->ownerable_type))
                    ->sortable()
                    ->searchable(query: function ($query, $search) {
                        return $query->where(function ($query) use ($search) {
                            $query->orWhere('id', 'like', "%{$search}%");

                            $query->orWhereHasMorph(
                                'ownerable',
                                [Company::class],
                                fn($q) => $q->where('name', 'like', "%{$search}%")
                            );
                            $query->orWhereHasMorph(
                                'ownerable',
                                [User::class],
                                fn($q) => $q->where('name', 'like', "%{$search}%")
                            );
                            $query->orWhereHasMorph(
                                'ownerable',
                                [Pilote::class],
                                fn($q) => $q->where('full_name', 'like', "%{$search}%")
                            );
                        });
                    })
                    ->formatStateUsing(function ($record) {
                        if (!$record->ownerable) {
                            return '-';
                        }

                        return match (get_class($record->ownerable)) {
                            Company::class, User::class => $record->ownerable->name,
                            Pilote::class => $record->ownerable->full_name,
                            default => '-',
                        };
                    }),

                Tables\Columns\TextColumn::make('balance')->label('Solde')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListWallets::route('/'),
            'create' => Pages\CreateWallet::route('/create'),
            'view' => Pages\ViewWallet::route('/{record}'),
            'edit' => Pages\EditWallet::route('/{record}/edit'),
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
