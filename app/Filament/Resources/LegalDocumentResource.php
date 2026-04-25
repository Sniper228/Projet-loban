<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\LegalDocument;
use Filament\Resources\Resource;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LegalDocumentResource\Pages;
use App\Filament\Resources\LegalDocumentResource\RelationManagers\AcceptancesRelationManager;

class LegalDocumentResource extends Resource
{
    protected static ?string $model = LegalDocument::class;

    protected static ?string $navigationGroup = 'Paramètres';

    protected static ?string $label = 'Document légal';

    protected static ?string $pluralLabel = 'Documents légaux';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du document')
                    ->schema([
                        Forms\Components\Select::make('legal_document_type_id')
                            ->label('Type de document')
                            ->native(false)
                            ->relationship('legalDocumentType', 'name')

                            ->required()
                            ->reactive()
                            ->validationMessages([
                                'required' => 'Le type de document est obligatoire.',
                            ]),

                        Forms\Components\TextInput::make('version')
                            ->label('Version')
                            ->required()
                            ->placeholder('Ex: 1.0, 1.1, 2.0')
                            ->unique(
                                table: LegalDocument::class,
                                column: 'version',
                                ignoreRecord: true,
                                modifyRuleUsing: function (Unique $rule, callable $get) {
                                    return $rule->where('legal_document_type_id', $get('legal_document_type_id'));
                                }
                            )
                            ->validationMessages([
                                'required' => 'La version est obligatoire.',
                                'unique' => 'Cette version existe déjà pour ce type de document.',
                            ]),

                        Forms\Components\DateTimePicker::make('effective_date')
                            ->label('Date d\'entrée en vigueur')
                            ->required()
                            ->native(false)
                            ->validationMessages([
                                'required' => 'La date d\'entrée en vigueur est obligatoire.',
                            ]),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Version active')
                            ->helperText('Une seule version peut être active par type')
                            ->default(false),
                    ])->columns(2),

                Forms\Components\Section::make('Contenu')
                    ->schema([
                        Forms\Components\Textarea::make('summary_changes')
                            ->label('Résumé des changements')
                            ->rows(3)
                            ->maxLength(1000)
                            ->helperText('Décrivez brièvement les principales modifications')
                            ->validationMessages([
                                'max' => 'Le résumé des changements ne peut pas dépasser 1000 caractères.',
                            ]),

                        Forms\Components\RichEditor::make('content')
                            ->label('Contenu du document')
                            ->required()
                            ->columnSpanFull()
                            ->validationMessages([
                                'required' => 'Le contenu du document est obligatoire.',
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('legalDocumentType.name')
                    ->label('Type')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'privacy_policy' => 'info',
                        'terms_of_service' => 'warning',
                        'cookies_policy' => 'success',
                        'gdpr_policy' => 'danger',
                        default => 'gray'
                    })
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('version')
                    ->label('Version')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('secondary'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('effective_date')
                    ->label('Date d\'entrée en vigueur')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->color(fn($record) => $record->effective_date->isFuture() ? 'warning' : 'success'),

                Tables\Columns\TextColumn::make('acceptances_count')
                    ->label('Acceptations')
                    ->counts('acceptances')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('summary_changes')
                    ->label('Changements')
                    ->limit(30)
                    ->placeholder('Aucun résumé')
                    ->wrap()
                    ->toggleable(),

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
                Tables\Filters\Filter::make('is_active')
                    ->label('Versions actives seulement')
                    ->query(fn(Builder $query): Builder => $query->where('is_active', true)),

                Tables\Filters\Filter::make('effective_date')
                    ->label('En vigueur maintenant')
                    ->query(fn(Builder $query): Builder => $query->where('effective_date', '<=', now())),

                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Voir'),

                    Tables\Actions\EditAction::make()
                        ->label('Modifier'),

                    Tables\Actions\Action::make('activate')
                        ->label('Activer')
                        ->icon('heroicon-m-check-circle')
                        ->color('success')
                        ->visible(fn(LegalDocument $record) => !$record->is_active)
                        ->requiresConfirmation()
                        ->modalHeading('Activer cette version')
                        ->modalDescription('Cette action désactivera toutes les autres versions de ce type de document.')
                        ->action(fn(LegalDocument $record) => $record->activate())
                        ->successNotificationTitle('Version activée avec succès'),

                    Tables\Actions\Action::make('preview')
                        ->label('Aperçu')
                        ->icon('heroicon-m-eye')
                        ->modalContent(fn(LegalDocument $record) => view('legal.legal-document-preview', compact('record')))
                        ->modalWidth('7xl'),

                    Tables\Actions\DeleteAction::make()
                        ->label('Supprimer'),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Supprimer la sélection'),
                    Tables\Actions\ForceDeleteBulkAction::make()
                        ->label('Supprimer définitivement'),
                    Tables\Actions\RestoreBulkAction::make()
                        ->label('Restaurer'),
                ]),
            ])
            ->defaultSort('effective_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            AcceptancesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLegalDocuments::route('/'),
            'create' => Pages\CreateLegalDocument::route('/create'),
            'view' => Pages\ViewLegalDocument::route('/{record}'),
            'edit' => Pages\EditLegalDocument::route('/{record}/edit'),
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
