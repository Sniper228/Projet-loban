<?php

namespace App\JsonApi\V1\Companies;

use App\Models\Company;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\Boolean;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Number;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsToMany;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Fields\Relations\HasOne;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

class CompanySchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = Company::class;

     public function includePaths(): iterable
    {
        return [
            'country',
            'vehicles',
            'transports',
            'driverContracts',
            'pilotes',
            'truckTrips',
            'tariffRules',
            'agencyVehicleSettings',
            'agencyPricingRules',
            'members',
            'activeDrivers',
            'withdrawals',
            'transactions',
            'wallet',
        ];
    }
    /**
     * Get the resource fields.
     *
     * @return array
     */
    public function fields(): array
    {
        return [
            ID::make()->uuid()->notSortable(),
            Str::make('name'),
            Str::make('code'),
            Str::make('slug'),
            Str::make('address'),
            Str::make('city'),
            Str::make('state'),
            Str::make('description'),
            Str::make('website'),
            Str::make('phone_secondary'),
            Str::make('email_secondary'),
            Str::make('commission_percentage'),
            Str::make('minimum_wallet_balance'),
            Str::make('wallet_warning_threshold'),
            Boolean::make('is_active'),
            Boolean::make('documents_validated'),
            Boolean::make('cash_payment_blocked'),
            DateTime::make('business_registration_date'),
            DateTime::make('economic_operator_card_expiry_date'),
            DateTime::make('responsible_person_identity_expiry_date'),
            DateTime::make('documents_validation_date'),

            DateTime::make('createdAt')->readOnly(),
            DateTime::make('updatedAt')->readOnly(),


            BelongsTo::make('country'),
            HasMany::make('vehicles'),
            HasMany::make('transports'),
            HasMany::make('driverContracts'),
            HasMany::make('pilotes'),
            HasMany::make('truckTrips'),
            HasMany::make('tariffRules'),
            HasMany::make('agencyVehicleSettings'),
            HasMany::make('agencyPricingRules'),
            BelongsToMany::make('members')->type('users'),
            BelongsToMany::make('activeDrivers')->type('pilotes'),
            HasMany::make('withdrawals'),
            HasMany::make('transactions'),
            HasOne::make('wallet'),
        ];
    }

    /**
     * Get the resource filters.
     *
     * @return array
     */
    public function filters(): array
    {
        return [
            WhereIdIn::make($this),
        ];
    }

    /**
     * Get the resource paginator.
     *
     * @return Paginator|null
     */
    public function pagination(): ?Paginator
    {
        return PagePagination::make();
    }

}
