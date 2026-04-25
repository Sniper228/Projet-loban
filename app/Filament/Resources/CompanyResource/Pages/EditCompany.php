<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\CompanyResource;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\Action::make('approve')
                ->label('Approuver')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Approuver la compagnie')
                ->modalDescription('Êtes-vous sûr de vouloir approuver cette compagnie ?')
                ->action(function () {
                    $this->record->update(['status' => 'approved']);
                    Notification::make()
                        ->title('Compagnie approuvée')
                        ->success()
                        ->send();
                })
                ->visible(fn() => $this->record->status !== 'approved'),

            Actions\Action::make('reject')
                ->label('Rejeter')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Rejeter la compagnie')
                ->modalDescription('Êtes-vous sûr de vouloir rejeter cette compagnie ?')
                ->action(function () {
                    $this->record->update(['status' => 'rejected']);
                    Notification::make()
                        ->title('Compagnie rejetée')
                        ->danger()
                        ->send();
                })
                ->visible(fn() => $this->record->status !== 'rejected'),

            Actions\Action::make('suspend')
                ->label('Suspendre')
                ->icon('heroicon-o-pause-circle')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Suspendre la compagnie')
                ->modalDescription('Êtes-vous sûr de vouloir suspendre cette compagnie ?')
                ->action(function () {
                    $this->record->update(['status' => 'suspended']);
                    Notification::make()
                        ->title('Compagnie suspendue')
                        ->warning()
                        ->send();
                })
                ->visible(fn() => $this->record->status !== 'suspended'),

            Actions\Action::make('mark_documents_incomplete')
                ->label('Documents incomplets')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Marquer les documents comme incomplets')
                ->modalDescription('Êtes-vous sûr de vouloir marquer les documents comme incomplets ?')
                ->action(function () {
                    $this->record->update(['status' => 'documents_incomplete']);
                    Notification::make()
                        ->title('Documents marqués comme incomplets')
                        ->warning()
                        ->send();
                })
                ->visible(fn() => $this->record->status !== 'documents_incomplete'),

            Actions\Action::make('reset_to_pending')
                ->label('Remettre en attente')
                ->icon('heroicon-o-clock')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Remettre en attente')
                ->modalDescription('Êtes-vous sûr de vouloir remettre cette compagnie en attente ?')
                ->action(function () {
                    $this->record->update(['status' => 'pending']);
                    Notification::make()
                        ->title('Compagnie remise en attente')
                        ->info()
                        ->send();
                })
                ->visible(fn() => $this->record->status !== 'pending'),
          //  Actions\DeleteAction::make(),
        ];
    }
}
