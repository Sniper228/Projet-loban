<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers\PermissionsRelationManager;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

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
                    table: 'roles',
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
                    'unique' => 'Ce rôle existe déjà pour ce guard.',
                    'max' => 'La désignation ne peut pas dépasser 255 caractères.',
                ])
                ->placeholder('Ex: admin'),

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

            Forms\Components\Select::make('permissions')
                ->label('Permissions')
                ->multiple()
                ->relationship('permissions', 'name')
                ->preload()
                ->placeholder('Sélectionnez des permissions (optionnel)')
                ->helperText('Assignez des permissions à ce rôle'),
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
            PermissionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
