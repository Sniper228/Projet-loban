<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Propaganistas\LaravelPhone\PhoneNumber;
use Filament\Forms\Components\DateTimePicker;
use App\Filament\Resources\UserResource\Pages;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\Tables\PhoneColumn;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'Utilisateur';

    protected static ?string $navigationGroup = 'Partenaires & Gestion';

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                Section::make('Informations de l’utilisateur')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nom')
                                ->required()
                                ->validationMessages([
                                    'required' => 'Veuillez saisir le :attribute.',
                                ])
                                ->maxLength(255),

                            TextInput::make('email')
                                ->label('Adresse e-mail')
                                ->email()
                                ->required()
                                ->maxLength(255)
                                ->rules([
                                    function (string $context, $record) {
                                        return [
                                            'required',
                                            'email:rfc,dns',
                                            'max:255',
                                            Rule::unique('users', 'email')
                                                ->ignore($record?->id ?? null)
                                                ->where(function ($query) {
                                                    return $query->whereNull('deleted_at');
                                                }),
                                        ];
                                    },
                                ])
                                ->helperText('L\'adresse e-mail doit être unique dans le système')
                                ->validationMessages([
                                    'required' => 'Veuillez saisir le :attribute.',
                                    'unique' => 'Cette adresse e-mail est déjà utilisée par un autre utilisateur.',
                                    'email' => 'Veuillez saisir une adresse e-mail valide.',
                                ]),

                            PhoneInput::make('phone')
                                ->countryStatePath('iso_code')
                                ->inputNumberFormat(PhoneInputNumberType::E164)
                                ->displayNumberFormat(PhoneInputNumberType::E164)
                                ->focusNumberFormat(PhoneInputNumberType::E164)
                                ->defaultCountry('TG')
                                ->label('Téléphone')
                                ->required()
                                ->unique(User::class, 'phone', ignoreRecord: true)
                                ->dehydrateStateUsing(function ($state, $set, $get) {
                                    if (blank($state)) {
                                        return $state;
                                    }
                                    try {
                                        $iso = strtoupper($get('iso_code') ?? 'TG');
                                        $formatted = new PhoneNumber($state, $iso);

                                        logger()->info('Numéro normalisé : ' . $formatted->formatE164());

                                        return $formatted;
                                    } catch (\Throwable $e) {
                                        logger()->error('Erreur format numéro : ' . $e->getMessage());
                                    }
                                    return $state;
                                })
                                ->validationMessages([
                                    'unique' => 'Ce numéro de téléphone est déjà utilisé.',
                                ]),

                            DateTimePicker::make('email_verified_at')
                                ->label('Email vérifié le')->validationMessages([
                                        'required' => 'Veuillez saisir le :attribute.',
                                    ]),
                        ]),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Sécurité')
                    ->schema([
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()->validationMessages([
                                    'required' => 'Veuillez saisir le :attribute.',
                                ])
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context): bool => $context === 'create'),
                    ])
                    ->collapsible(),

                Section::make('Rôles et autorisations')
                    ->schema([
                        Select::make('roles')
                            ->label('Rôles')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload()
                            ->required()
                            ->minItems(1)
                            ->validationMessages([
                                'required' => 'Veuillez sélectionner au moins un rôle.',
                                'min' => 'Au moins un rôle doit être sélectionné.',
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([

                Tables\Columns\TextColumn::make('name')->label('Nom complet')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                PhoneColumn::make('phone')
                    ->label('Téléphone')
                    ->countryColumn('iso_code')
                    ->displayFormat(PhoneInputNumberType::E164)
                    ->sortable(),
                Tables\Columns\TextColumn::make('code')
                ->copyable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('roles.name')->label('Rôles')
                    ->badge(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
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
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
