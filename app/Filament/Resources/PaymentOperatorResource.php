<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\PaymentOperator;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PaymentOperatorResource\Pages;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use App\Filament\Resources\PaymentOperatorResource\RelationManagers;

class PaymentOperatorResource extends Resource
{

    protected static ?string $model = PaymentOperator::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Paramètres';
    protected static ?string $label = 'Opérateur de Paiement';
    protected static ?string $pluralLabel = 'Opérateurs de Paiement';

    public static function form(Form $form): Form
    {
        return $form->schema([
            SpatieMediaLibraryFileUpload::make('ico')
                ->label('Icone')
                ->collection('ico')
                ->acceptedFileTypes(['image/*'])
                ->image()
                ->imageEditor()
                ->maxSize(2048),
            Forms\Components\TextInput::make('code')
                ->label('Code')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255)
                ->placeholder('tmoney, flooz, moov')
                ->columnSpan(1),

            Forms\Components\TextInput::make('name')
                ->label('Nom')
                ->required()
                ->maxLength(255)
                ->placeholder('T-Money, Flooz')
                ->columnSpan(1),

            Forms\Components\TextInput::make('adapter_class')
                ->label('Classe Adaptateur')
                ->required()
                ->maxLength(255)
                ->placeholder('App\Http\\Services\\PaymentOperators\\XxxxxXxxxAdapter')
                ->columnSpanFull(),

            Forms\Components\Toggle::make('is_active')
                ->label('Actif')
                ->default(true)
                ->columnSpan(1),

            Forms\Components\Section::make('Configuration API')
                ->schema([
                    Forms\Components\TextInput::make('config.base_url')
                        ->label('URL de Base')
                        ->url()
                        ->required(),

                    Forms\Components\TextInput::make('config.api_key')
                        ->label('Clé API')
                        ->required()
                        ->password()
                        ->revealable(),

                    Forms\Components\TextInput::make('config.secret')
                        ->label('Secret')
                        ->password()
                        ->revealable(),

                    Forms\Components\TextInput::make('config.merchant_id')
                        ->label('ID Marchand'),

                    Forms\Components\KeyValue::make('config.extra')
                        ->label('Configuration supplémentaire')
                        ->keyLabel('Paramètre')
                        ->valueLabel('Valeur'),
                ])
                ->columnSpanFull()
                ->collapsible(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('ico')
                    ->collection('ico')
                    ->circular(),

                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable(),

                // Tables\Columns\TextColumn::make('adapter_class')
                //     ->label('Adaptateur')
                //     ->limit(50)
                //     ->tooltip(function ($record) {
                //         return $record->adapter_class;
                //     }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('countries.name')
                    ->label('Pays')
                    ->badge()
                    ->separator(','),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut')
                    ->boolean(),
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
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
            //
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentOperators::route('/'),
            'create' => Pages\CreatePaymentOperator::route('/create'),
            'edit' => Pages\EditPaymentOperator::route('/{record}/edit'),
        ];
    }
}
