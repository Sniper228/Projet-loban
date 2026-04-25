<?php

namespace App\Filament\Resources;

use Filament\Tables;
use App\Models\Transport;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Enums\TransportPaymentMethod;
use Filament\Tables\Enums\FiltersLayout;
use App\Filament\Resources\TransportResource\Pages;

class TransportResource extends Resource
{
    protected static ?string $model = Transport::class;
    protected static ?string $navigationIcon = 'heroicon-o-rocket-launch';
    protected static ?string $modelLabel = 'Transport';
    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('status')->badge(),

                Tables\Columns\TextColumn::make('reference')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('code')
                ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.name')
                
                    ->sortable(),
                Tables\Columns\TextColumn::make('pilote.full_name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_price')
                    ->money('XOF')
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
                \Filament\Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Méthode de paiement')
                    ->options(TransportPaymentMethod::class),
                \Filament\Tables\Filters\SelectFilter::make('company')
                  ->label('Compagnie partenaires')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload()
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->filtersFormWidth(\Filament\Support\Enums\MaxWidth::FourExtraLarge)
            ->filtersFormMaxHeight('400px')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTransports::route('/'),
            // 'create' => Pages\CreateTransport::route('/create'),
            'view' => Pages\ViewTransport::route('/{record}'),
            'edit' => Pages\EditTransport::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
