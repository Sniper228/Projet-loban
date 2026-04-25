<?php

namespace App\Providers;

use App\Events\TransportCompleted;
use App\Listeners\TransportPaymentListener;
use App\Models\AgencyPricingRule;
use App\Models\AgencyVehicleSetting;
use App\Models\Company;
use App\Models\CountryOperator;
use App\Models\DriverContract;
use App\Models\LegalDocumentType;
use App\Models\Notification;
use App\Models\PaymentOperator;
use App\Models\Permission;
use App\Models\Pilote;
use App\Models\PiloteInvitation;
use App\Models\PricingRuleTemplate;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\Transport;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\VehicleType;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Policies\AgencyPricingRulePolicy;
use App\Policies\AgencyVehicleSettingPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\CountryOperatorPolicy;
use App\Policies\DriverContractPolicy;
use App\Policies\LegalDocumentTypePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\PaymentOperatorPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\PiloteInvitationPolicy;
use App\Policies\PilotePolicy;
use App\Policies\PricingRuleTemplatePolicy;
use App\Policies\RolePolicy;
use App\Policies\TransactionPolicy;
use App\Policies\TransportPolicy;
use App\Policies\UserPolicy;
use App\Policies\VehicleAssignmentPolicy;
use App\Policies\VehiclePolicy;
use App\Policies\VehicleTypePolicy;
use App\Policies\WalletPolicy;
use App\Policies\WalletTransactionPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Schema::defaultStringLength(250);

        Event::listen(
            TransportCompleted::class,
            TransportPaymentListener::class,
        );
        Gate::policy(AgencyPricingRule::class, AgencyPricingRulePolicy::class);
        Gate::policy(VehicleAssignment::class, VehicleAssignmentPolicy::class);
        Gate::policy(DriverContract::class, DriverContractPolicy::class);
        Gate::policy(AgencyVehicleSetting::class, AgencyVehicleSettingPolicy::class);
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
        Gate::policy(Pilote::class, PilotePolicy::class);
        Gate::policy(PricingRuleTemplate::class, PricingRuleTemplatePolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Transaction::class, TransactionPolicy::class);
        Gate::policy(Transport::class, TransportPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Vehicle::class, VehiclePolicy::class);
        Gate::policy(VehicleType::class, VehicleTypePolicy::class);
        Gate::policy(Wallet::class, WalletPolicy::class);
        Gate::policy(WalletTransaction::class, WalletTransactionPolicy::class);
        Gate::policy(CountryOperator::class, CountryOperatorPolicy::class);
        Gate::policy(LegalDocumentType::class, LegalDocumentTypePolicy::class);
        Gate::policy(Notification::class, NotificationPolicy::class);
        Gate::policy(PaymentOperator::class, PaymentOperatorPolicy::class);
        Gate::policy(PiloteInvitation::class, PiloteInvitationPolicy::class);
        Gate::before(function (User $user, string $ability) {
            return $user->isSuperAdmin() ? true : null;
        });
    }
}
