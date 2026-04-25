<?php

namespace App\Filament\Agency\Resources\DriverContractResource\Pages;

use App\Filament\Agency\Resources\DriverContractResource;
use App\Models\Pilote;
use App\Models\PiloteInvitation;
use App\Enums\PiloteInvitationStatus;
use App\Notifications\PiloteInvitationNotification;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Propaganistas\LaravelPhone\PhoneNumber;
class ListDriverContracts extends ListRecords
{
    protected static string $resource = DriverContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('invite')
            ->label('Inviter un porteur')
            ->icon('heroicon-o-envelope')
            ->color('success')
            ->form([
                TextInput::make('code')
                    ->label('Code du porteur')
                    ->placeholder('Ex: PRT001')
                    ->maxLength(255)
                    ->helperText('Saisissez au moins l\'un des trois identifiants'),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->placeholder('Ex: porteur@example.com')
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Téléphone')
                    ->placeholder('Ex: +22890123456')
                    ->maxLength(255),
                Textarea::make('message')
                    ->label('Message (optionnel)')
                    ->placeholder('Ajoutez un message personnalisé pour cette affectation...')
                    ->rows(4)
                    ->maxLength(1000),
            ])
            ->mutateFormDataUsing(function (array $data): array {
                if (!empty($data['phone'])) {
                    try {
                        $phoneNumber = new PhoneNumber($data['phone'], 'TG');
                        $data['phone'] = $phoneNumber->formatE164();
                    } catch (\Exception $e) {
                    }
                }
                return $data;
            })
            ->modalHeading('Affecter un porteur')
            ->modalDescription('Saisissez le code, l\'email ou le téléphone du porteur à affecter.')
            ->action(function (array $data) {
                $user = auth()->user();
                $company = Filament::getTenant();

                if (!$company) {
                    Notification::make()
                        ->title('Erreur')
                        ->body('Vous devez être associé à une compagnie pour envoyer des invitations.')
                        ->danger()
                        ->send();
                    return;
                }

                // Vérifier qu'au moins un identifiant est fourni
                if (empty($data['code']) && empty($data['email']) && empty($data['phone'])) {
                    Notification::make()
                        ->title('Erreur de validation')
                        ->body('Vous devez fournir au moins le code, l\'email ou le téléphone du pilote.')
                        ->danger()
                        ->send();
                    return;
                }

                // Rechercher le pilote par code, email ou téléphone
                $pilote = null;
                
                if (!empty($data['code'])) {
                    $pilote = Pilote::where('code', $data['code'])->first();
                } elseif (!empty($data['email'])) {
                    $pilote = Pilote::where('email', $data['email'])->first();
                } elseif (!empty($data['phone'])) {
                    try {
                        $phoneNumber = new PhoneNumber($data['phone'], 'TG');
                        $normalizedPhone = $phoneNumber->formatE164();
                        $pilote = Pilote::where('phone', $normalizedPhone)
                            ->orWhere('phone', $data['phone'])
                            ->first();
                    } catch (\Exception $e) {
                        $pilote = Pilote::where('phone', $data['phone'])->first();
                    }
                }

                if (!$pilote) {
                    Notification::make()
                        ->title('Pilote non trouvé')
                        ->body('Aucun pilote trouvé avec les informations fournies. Vérifiez le code, l\'email ou le téléphone.')
                        ->danger()
                        ->send();
                    return;
                }

                // Vérifier si le pilote a déjà un contrat actif avec cette compagnie
                $existingContract = \App\Models\DriverContract::where('pilote_id', $pilote->id)
                    ->where('company_id', $company->id)
                    ->where('status', 'active')
                    ->whereNull('end_date')
                    ->first();

                if ($existingContract) {
                    Notification::make()
                        ->title('Invitation impossible')
                        ->body('Ce pilote est déjà lié à votre compagnie.')
                        ->warning()
                        ->send();
                    return;
                }

                // Vérifier s'il y a déjà une invitation en attente
                $existingInvitation = PiloteInvitation::where('company_id', $company->id)
                    ->where('pilote_id', $pilote->id)
                    ->where('status', PiloteInvitationStatus::Pending)
                    ->where('expires_at', '>', now())
                    ->first();

                if ($existingInvitation) {
                    Notification::make()
                        ->title('Invitation en cours')
                        ->body('Une invitation est déjà en cours pour ce pilote.')
                        ->warning()
                        ->send();
                    return;
                }

                // Créer l'invitation
                $invitation = PiloteInvitation::create([
                    'company_id' => $company->id,
                    'pilote_id' => $pilote->id,
                    'email' => $pilote->email,
                    'phone' => $pilote->phone,
                    'message' => $data['message'] ?? null,
                    'sent_by' => $user->id,
                    'status' => PiloteInvitationStatus::Pending,
                    'expires_at' => now()->addDays(7),
                ]);

                // Charger les relations
                $invitation->load('company');

                // Envoyer la notification au pilote si il a un user
                if ($pilote->user) {
                    $pilote->user->notify(new PiloteInvitationNotification($invitation));
                }

                Notification::make()
                    ->title('Invitation envoyée')
                    ->body("L'invitation a été envoyée avec succès.")
                    ->success()
                    ->send();
            }),
      
        ];
    }
}
