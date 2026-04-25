<?php

namespace App\Filament\Agency\Resources;

use App\Filament\Agency\Resources\PiloteInvitationResource\Pages;
use App\Models\PiloteInvitation;
use App\Enums\PiloteInvitationStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class PiloteInvitationResource extends Resource
{
    protected static ?string $model = PiloteInvitation::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $modelLabel = 'Invitation';

    protected static ?string $pluralModelLabel = 'Invitations';

    protected static ?string $navigationGroup = 'Gestion des resources';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de l\'invitation')
                    ->schema([
                        Forms\Components\Select::make('pilote_id')
                            ->label('Pilote')
                            ->relationship('pilote', 'full_name')
                            ->searchable()
                            ->preload()
                            ->native(false),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(250),
                        Forms\Components\TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(250),
                        Forms\Components\TextInput::make('token')
                            ->label('Token')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Généré automatiquement'),
                        Forms\Components\Select::make('status')
                            ->label('Statut')
                            ->options([
                                'pending' => 'En attente',
                                'accepted' => 'Acceptée',
                                'rejected' => 'Refusée',
                                'expired' => 'Expirée',
                            ])
                            ->required()
                            ->native(false),
                        Forms\Components\DateTimePicker::make('expires_at')
                            ->label('Expire le')
                            ->required(),
                        Forms\Components\DateTimePicker::make('accepted_at')
                            ->label('Acceptée le'),
                        Forms\Components\DateTimePicker::make('rejected_at')
                            ->label('Refusée le'),
                        Forms\Components\Textarea::make('message')
                            ->label('Message')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $company = Filament::getTenant();
                if ($company) {
                    $query->where('company_id', $company->id);
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('pilote.code')
                    ->label('Code Pilote')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pilote.full_name')
                    ->label('Pilote')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->default('—'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable()
                    ->default('—'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (PiloteInvitationStatus $state): string => match ($state) {
                        PiloteInvitationStatus::Pending => 'warning',
                        PiloteInvitationStatus::Accepted => 'success',
                        PiloteInvitationStatus::Rejected => 'danger',
                        PiloteInvitationStatus::Expired => 'gray',
                    })
                    ->formatStateUsing(fn (PiloteInvitationStatus $state): string => $state->getLabel()),
                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Expire le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->color(fn (PiloteInvitation $record) => $record->expires_at && $record->expires_at->isPast() ? 'danger' : null),
                Tables\Columns\TextColumn::make('accepted_at')
                    ->label('Acceptée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('rejected_at')
                    ->label('Refusée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('sentBy.name')
                    ->label('Envoyée par')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'accepted' => 'Acceptée',
                        'rejected' => 'Refusée',
                        'expired' => 'Expirée',
                    ])
                    ->native(false),
            ], layout: \Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                ])
            ])
            ->bulkActions([

            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListPiloteInvitations::route('/'),
            'view' => Pages\ViewPiloteInvitation::route('/{record}'),
        ];
    }
}
