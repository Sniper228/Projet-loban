<?php

namespace App\Livewire;

use Livewire\Attributes\Lazy;
use Filament\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Livewire\Component;

#[Lazy]
class AddPayment extends Component implements HasForms, HasActions
{
    use InteractsWithActions;
    use InteractsWithForms;

    public function openPaymentModal()
    {

    return Action::make('add_payment')
            ->label('Recharger le port-feuille')
            ->modalHeading('Ajouter un paiement')
            ->modalDescription('Choisissez un moyen de paiement et saisissez le montant.')
            ->form([
                Select::make('payment_method')
                    ->label('Moyen de paiement')
                    ->options([
                        'credit_card' => 'Carte de crédit',
                        'paypal' => 'PayPal',
                        'bank_transfer' => 'Virement bancaire',
                    ])
                    ->required(),
                TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
            ])
            ->action(function (array $data) {
                // Placeholder pour traiter le paiement (intégrez votre logique ici, ex. : appel à un service de paiement, enregistrement en base de données)
                // Exemple : PaymentService::process($data['payment_method'], $data['amount']);

                // Notification de succès (optionnelle)
                Notification::make()
                    ->title('Paiement ajouté')
                    ->body('Le paiement a été traité avec succès !')
                    ->success()
                    ->send();
            });
    }

    public function render()
    {
        return view('livewire.add-payment');
    }
}
