<?php

namespace App\Filament\Agency\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Transport;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Enums\TransportPaymentMethod;
use App\Filament\Agency\Resources\TransportResource\Pages;

class TransportResource extends Resource
{
    protected static ?string $model = Transport::class;

    protected static ?string $navigationIcon = 'heroicon-o-rocket-launch';

    protected static ?string $modelLabel = 'Transports';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('customer_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('pilote_id')
                    ->numeric(),
                Forms\Components\TextInput::make('departure_address')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('arrival_address')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('departure_latitute')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('departure_longitude')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('arrival_latitute')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('arrival_longitude')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('distance')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(191),
                Forms\Components\Textarea::make('note')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('weight')
                    ->required()
                    ->numeric(),
                Forms\Components\Toggle::make('assistance')
                    ->required(),
                Forms\Components\TextInput::make('assistance_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('total_price')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('status')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('status')->label('Statut'),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Montant net (boîte)')
                    ->numeric(2)
                    ->sortable()
                    ->money('XOF')
                    ->state(function ($record): float|int {
                        $commissionRate = $record->commission ?? 0;
                        $commissionAmount = $record->total_price * ($commissionRate / 100);
                        $netAmount = $record->total_price - $commissionAmount;

                        return $netAmount;
                    })
                    ->description(function ($record) {
                        $commissionRate = $record->commission ?? 0;
                        $commissionAmount = $record->total_price * ($commissionRate / 100);
                        return 'Commission : ' . number_format($commissionAmount, 2) . ' FCFA';
                    }),

                Tables\Columns\TextColumn::make('payment_method')->label('Type de paiement'),

                Tables\Columns\TextColumn::make('customer.name')->label('Client')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('note')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pilote.full_name')->label('Porteur')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('departure_address')->label('Départ')
                    ->searchable(),
                Tables\Columns\TextColumn::make('arrival_address')->label('Arrivé')
                    ->searchable(),
                Tables\Columns\TextColumn::make('commission')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                \Filament\Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Méthode de paiement')
                    ->options(TransportPaymentMethod::class),

                \Filament\Tables\Filters\SelectFilter::make('pilote_id')
                    ->label('Porteur')
                    ->relationship(
                        'pilote',
                        'full_name',
                        fn(\Illuminate\Database\Eloquent\Builder $query) => $query->whereHas('driverContracts', function (\Illuminate\Database\Eloquent\Builder $q) {
                            //  $q->where('status', 'active');
                        })
                    )
                    ->searchable()
                    ->preload()


            ], layout: \Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->filtersFormWidth(\Filament\Support\Enums\MaxWidth::FourExtraLarge)
            ->filtersFormMaxHeight('400px')
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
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
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransports::route('/'),
            'view' => Pages\ViewTransport::route('/{record}'),
        ];
    }
}
