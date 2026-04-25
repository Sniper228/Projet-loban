<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CountryResource\Pages;
use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $modelLabel = 'Pays';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(191)
                    ->unique(Country::class, 'name', ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'Le nom du pays est obligatoire.',
                        'max' => 'Le nom du pays ne peut pas dépasser 191 caractères.',
                        'unique' => 'Ce nom de pays existe déjà.',
                    ]),
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(2)
                    ->unique(Country::class, 'code', ignoreRecord: true)
                    ->helperText('Code ISO 3166-1 alpha-2 (ex: US, FR)')
                    ->validationMessages([
                        'required' => 'Le code pays est obligatoire.',
                        'max' => 'Le code pays doit contenir exactement 2 caractères.',
                        'unique' => 'Ce code pays existe déjà.',
                    ]),
                Forms\Components\TextInput::make('code_alpha3')
                    ->required()
                    ->maxLength(3)
                    ->unique(Country::class, 'code_alpha3', ignoreRecord: true)
                    ->helperText('Code ISO 3166-1 alpha-3 (ex: USA, FRA)')
                    ->validationMessages([
                        'required' => 'Le code alpha-3 est obligatoire.',
                        'max' => 'Le code alpha-3 doit contenir exactement 3 caractères.',
                        'unique' => 'Ce code alpha-3 existe déjà.',
                    ]),
                Forms\Components\TextInput::make('currency_code')
                    ->maxLength(3)
                    ->default(null)
                    ->helperText('Code de devise ISO 4217 (ex: USD, EUR)')
                    ->validationMessages([
                        'max' => 'Le code de devise doit contenir exactement 3 caractères.',
                    ]),
                Forms\Components\TextInput::make('phone_prefix')
                    ->tel()
                    ->maxLength(10)
                    ->default(null)
                    ->unique(Country::class, 'phone_prefix', ignoreRecord: true)
                    ->helperText('Indicatif téléphonique international (ex: +1, +33)')
                    ->validationMessages([
                        'max' => 'L\'indicatif téléphonique ne peut pas dépasser 10 caractères.',
                        'unique' => 'Cet indicatif téléphonique existe déjà.',
                    ]),
                Forms\Components\TextInput::make('timezone')
                    ->maxLength(191)
                    ->default(null)
                    ->helperText('Fuseau horaire principal (ex: Europe/Paris)')
                    ->validationMessages([
                        'max' => 'Le fuseau horaire ne peut pas dépasser 191 caractères.',
                    ]),
                Forms\Components\Toggle::make('is_active')
                    ->required()
                    ->default(true)
                    ->validationMessages([
                        'required' => 'Le statut actif/inactif est obligatoire.',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('code_alpha3')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('secondary'),
                Tables\Columns\TextColumn::make('currency_code')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->placeholder('N/A'),
                Tables\Columns\TextColumn::make('phone_prefix')
                    ->searchable()
                    ->sortable()
                    ->placeholder('N/A'),
                Tables\Columns\TextColumn::make('timezone')
                    ->searchable()
                    ->sortable()
                    ->placeholder('N/A')
                    ->wrap(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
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
                Tables\Filters\SelectFilter::make('is_active')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ])
                    ->label('Status'),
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
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('name');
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
            'index' => Pages\ListCountries::route('/'),
            'create' => Pages\CreateCountry::route('/create'),
            'view' => Pages\ViewCountry::route('/{record}'),
            'edit' => Pages\EditCountry::route('/{record}/edit'),
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
