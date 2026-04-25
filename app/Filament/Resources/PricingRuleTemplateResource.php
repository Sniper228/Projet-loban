<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\PricingRuleTemplate;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PricingRuleTemplateResource\Pages;

class PricingRuleTemplateResource extends Resource
{
    protected static ?string $model = PricingRuleTemplate::class;

    protected static ?string $navigationGroup = 'Paramètres';
    protected static ?string $modelLabel = 'Modèle de tarification';
    protected static ?string $pluralModelLabel = 'Modèles de tarification';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('label')
                    ->label('Définition')
                    ->required()
                    ->maxLength(191)
                    ->unique(PricingRuleTemplate::class, 'label', ignoreRecord: true)
                    ->validationMessages([
                        'required' => 'La définition est obligatoire.',
                        'max' => 'La définition ne peut pas dépasser 191 caractères.',
                        'unique' => 'Cette définition existe déjà.',
                    ]),
                Forms\Components\TextInput::make('condition')
                    ->label('Condition (ex: night, weight>50)')
                    ->nullable()
                    ->maxLength(255)
                    ->unique(PricingRuleTemplate::class, 'condition', ignoreRecord: true)
                    ->helperText('Condition optionnelle pour appliquer cette règle')
                    ->validationMessages([
                        'max' => 'La condition ne peut pas dépasser 255 caractères.',
                        'unique' => 'Cette condition existe déjà.',
                    ]),
                Forms\Components\Textarea::make('description')
                    ->label('Description détaillée')
                    ->maxLength(1000)
                    ->rows(3)
                    ->columnSpanFull()
                    ->validationMessages([
                        'max' => 'La description ne peut pas dépasser 1000 caractères.',
                    ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->label('Définition')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('condition')
                    ->label('Condition')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Aucune condition')
                    ->badge()
                    ->color('secondary'),
                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->limit(50)
                    ->placeholder('Aucune description')
                    ->wrap(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('with_condition')
                    ->label('Avec condition')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('condition')),
                Tables\Filters\Filter::make('without_condition')
                    ->label('Sans condition')
                    ->query(fn(Builder $query): Builder => $query->whereNull('condition')),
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
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Supprimer la sélection'),
                ]),
            ])
            ->defaultSort('label');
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
            'index' => Pages\ListPricingRuleTemplates::route('/'),
            'create' => Pages\CreatePricingRuleTemplate::route('/create'),
            'view' => Pages\ViewPricingRuleTemplate::route('/{record}'),
            'edit' => Pages\EditPricingRuleTemplate::route('/{record}/edit'),
        ];
    }
}
