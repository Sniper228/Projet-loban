<?php

namespace App\JsonApi\V1\TruckTrips;

use App\Models\TruckTrip;
use LaravelJsonApi\Eloquent\Schema;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\Boolean;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Relations\HasOne;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Filters\Scope;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;

class TruckTripSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = TruckTrip::class;
    protected bool $selfLink = false;
    public function includePaths(): iterable
    {
        return [
            'corridor',
            'vehicle',
            'company',
            'truck',
            'stops',
            'bookings',
            'vehicleType',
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
            Str::make('departure_date'),
            Str::make('arrival_date'),
            Str::make('total_capacity_kg'),
            Str::make('available_capacity_kg'),
            Boolean::make('is_return_trip'),
            Str::make('status'),
            DateTime::make('created_at')->sortable()->readOnly(),
            DateTime::make('updated_at')->sortable()->readOnly(),

            BelongsTo::make('corridor'),
            BelongsTo::make('vehicleType'),
            BelongsTo::make('vehicle'),
            BelongsTo::make('company'),
            BelongsTo::make('truck'),
            HasMany::make('stops'),
            HasMany::make('bookings')->type('transports'),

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
            Scope::make('vehicle'),
            Scope::make('corridor'),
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
