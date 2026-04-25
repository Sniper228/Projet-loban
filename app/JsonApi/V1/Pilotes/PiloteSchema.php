<?php

namespace App\JsonApi\V1\Pilotes;

use App\Models\Pilote;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\Boolean;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Fields\Relations\HasOne;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\Scope;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

class PiloteSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = Pilote::class;

    protected bool $selfLink = false;
    public function includePaths(): iterable
    {
        return [
            'user',
            'company',
            'piloteInvitation',
            'vehicleAssignments',
            'transports',
            'currentVehicle',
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

            Str::make('full_name'),
            Str::make('email'),
            Str::make('code'),
            Str::make('phone'),
            Str::make('address'),
            DateTime::make('birth_date'),
            Str::make('license_number'),
            DateTime::make('license_obtained_date'),
            DateTime::make('license_expiry_date'),
            Str::make('license_type'),
            Str::make('identity_card_number'),
            Str::make('identity_document_type'),
            DateTime::make('identity_card_expiry_date'),
            Str::make('professional_card_number'),
            DateTime::make('professional_card_expiry_date'),
            Str::make('status'),
            Boolean::make('is_active'),
            Str::make('documents_validated'),
            DateTime::make('documents_validation_date'),
            Str::make('validator_id'),
            Str::make('comments'),
            Str::make('status_history'),


            DateTime::make('createdAt')->sortable()->readOnly(),
            DateTime::make('updatedAt')->sortable()->readOnly(),


            BelongsTo::make('user'),
            BelongsTo::make('company'),
            BelongsTo::make('piloteInvitation'),
            HasMany::make('vehicleAssignments'),
            HasMany::make('transports'),
            HasMany::make('currentVehicle')->type('vehicles'),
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
            Scope::make('vehicleAssignment'),
            Scope::make('entreprise')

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
