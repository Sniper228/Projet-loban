<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermissionResource\Pages;
use App\Models\Permission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    protected static ?string $navigationGroup = 'Accès & Sécurité';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->label('Désignation')
                ->required()
                ->maxLength(255)
                ->unique(
                    table: 'permissions',
                    column: 'name',
                    modifyRuleUsing: function ($rule, $component) {
                        $record = $component->getRecord();
                        $livewire = $component->getLivewire();
                        $guardName = data_get($livewire->data, 'guard_name', 'web');

                        return $rule
                            ->where('guard_name', $guardName)
                            ->ignore($record?->id);
                    }
                )
                ->validationMessages([
                    'required' => 'La désignation est obligatoire.',
                    'unique' => 'Cette permission existe déjà pour ce guard.',
                    'max' => 'La désignation ne peut pas dépasser 255 caractères.',
                ])
                ->placeholder('Ex: create users'),

            Forms\Components\Select::make('guard_name')
                ->label('Guard')
                ->required()
                ->options([
                    'web' => 'Web',
                    'api' => 'API',
                ])
                ->default('web')
                ->selectablePlaceholder(false)
                ->native(false)
                ->reactive()
                ->validationMessages([
                    'required' => 'Le guard est obligatoire.',
                ]),

            Forms\Components\Select::make('roles')
                ->label('Rôles')
                ->multiple()
                ->relationship('roles', 'name')
                ->preload()
                ->placeholder('Sélectionnez des rôles (optionnel)')
                ->helperText('Assignez cette permission à des rôles existants'),
        ])
        ->columns(1);
}
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Désignation')
                    ->searchable(),
                Tables\Columns\TextColumn::make('guard_name')->label('guarde')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => Pages\ListPermissions::route('/'),
            'create' => Pages\CreatePermission::route('/create'),
            'edit' => Pages\EditPermission::route('/{record}/edit'),
        ];
    }
}
