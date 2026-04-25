<?php
namespace App\Filament\Agency\Pages;


use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use App\Models\PaymentOperator;
use Illuminate\Support\Facades\Auth;
use App\Http\Services\PaymentService;
use Filament\Forms\Components\Select;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;

class AddPayment extends Page implements HasForms
{
    use InteractsWithForms;
    protected static bool $shouldSkipAuthorization = true;
    protected static string $view = 'filament.agency.pages.add-payment';
    protected static ?string $navigationIcon = 'heroicon-o-wallet';
    protected static ?string $title = 'Portefeuilles';


    public ?string $redirectUrl = null;

    public ?array $data = [];
    public static function canAccess(): bool
    {
        return true;
    }
    public function form(Form $form): Form
    {
        $tenant = Filament::getTenant();
        $countryCode = $tenant->country->code ?? 'FR';
        return $form
            ->schema([
                Select::make('payment_operator_code')
                    ->label('Opérateur de paiement')
                    ->options(function () use ($countryCode) {
                        return PaymentOperator::where('is_active', true)
                            ->pluck('name', 'code')
                            ->toArray();
                    })


                    ->required()
                ,
                // \Ysfkaya\FilamentPhoneInput\Forms\PhoneInput::make('phone')
                //     ->inputNumberFormat(\Ysfkaya\FilamentPhoneInput\PhoneInputNumberType::E164) // Enregistre avec l’indicatif, ex: +22890xxxxxx
                //     ->displayNumberFormat(\Ysfkaya\FilamentPhoneInput\PhoneInputNumberType::E164) // Affichage identique
                //     ->focusNumberFormat(\Ysfkaya\FilamentPhoneInput\PhoneInputNumberType::E164) // Même chose quand on focus
                //     ->label('Téléphone')
                //     ->required(),
                TextInput::make('amount')
                    ->label('Montant')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                TextInput::make('phone')
                    ->label('Telephone')
                    ->required(),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        $user = Auth::user();
        $tenant = Filament::getTenant();
        $countryCode = $tenant->country->code ?? 'FR';
        $paymentService = new PaymentService($countryCode, $data['payment_operator_code']); // $data['payment_operator_code'] = code de l'opérateur sélectionné
        $result = $paymentService->initializePayment([
            'amount' => $data['amount'],
            'phone' => $data['phone'],
            'firstname' => $user->name ?? null,
            'lastname' => 'Mr/Mme',
            'owner_type' => \App\Models\Company::class,
            'owner_id' => Filament::getTenant()->id,
            'user_id' => Auth::id() ?? null,
        ]);

        if ($result['status']) {
            $this->redirectUrl = $result['data']['url'] ?? null;
            Notification::make()
                ->title('Paiement initié')
                ->body('Redirection vers la page de paiement…')
                ->success()
                ->send();
            $this->dispatch('openUrl', url: $result['data']['url']);
        } else {
            Notification::make()
                ->title('Erreur')
                ->body($result['data']['message'] ?? 'Une erreur est survenue.')
                ->danger()
                ->send();
        }

        $this->form->fill();
    }

}
