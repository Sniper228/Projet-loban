<?php

namespace App\Filament\Resources\CompanyResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Http\Services\RoleService;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Actions\AttachAction;
use Filament\Resources\RelationManagers\RelationManager;

class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Toggle::make('is_owner')
                    ->label('Est le Gérant ?')
                    ->inline(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([

                Tables\Columns\IconColumn::make('is_owner')
                    ->label('Gérant')
                    ->icon(fn ($record) => $record->pivot->is_owner ? 'heroicon-o-star' : 'heroicon-o-user')
                    ->color(fn ($record) => $record->pivot->is_owner ? 'warning' : 'gray'),
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('roles.name')->badge(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->after(function (Tables\Actions\AttachAction $action, $record, array $data) {

                        $user = $record;
                        $company = $this->getOwnerRecord();
                        $tenantRoleService = new RoleService();
                        $tenantRoleService->assignAdminRole($company, $user);

                    })
                    ->label('Ajouter des membres')->preloadRecordSelect()->form(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),
                        Forms\Components\Toggle::make('is_owner')
                            ->label('Est propriétaire ?')
                            ->inline(),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DetachAction::make(),
            ]);
    }
}

/**
 * $tenant->users()->attach($user);
        $tenantRoleService = new TenantRoleService;
        $tenantRoleService->assignOwnerRole($tenant, $user);
 */
