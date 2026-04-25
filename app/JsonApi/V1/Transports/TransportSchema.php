<?php

namespace App\JsonApi\V1\Transports;

use App\Models\Transport;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\Scope;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

class TransportSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = Transport::class;
    protected bool $selfLink = false;
    public function includePaths(): iterable
    {
        return [
            'customer',
            'vehicleType',
            'company',
            'pilote',
            'country',
            'truckTrip',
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
            Str::make('custumor_id'),
            Str::make('company_id'),
            Str::make('pilote_id'),
            Str::make('country_id'),
            Str::make('departure_address'),
            Str::make('arrival_address'),
            Str::make('distance'),
            Str::make('weight'),
            Str::make('total_price'),
            Str::make('rules_applied'),
            Str::make('transport_type'),
            Str::make('status'),
            Str::make('note'),
            Str::make('departure_latitute'),
            Str::make('departure_longitude'),
            Str::make('arrival_lattitute'),
            Str::make('arrival_longitude'),
            Str::make('title'),
            Str::make('assistance_count'),
            Str::make('reference'),
            Str::make('code'),
            Str::make('fragile'),
            Str::make('floor'),
            Str::make('commission'),
            Str::make('vehicle_type_id'),
            Str::make('truck_trip_id'),
            Str::make('accepted_at'),
            Str::make('progressed_at'),
            Str::make('completed_at'),
            Str::make('canceled_at'),
            Str::make('payment_status'),
            Str::make('payment_processed_at'),
            Str::make('payment_failed_at'),
            Str::make('payment_error'),
            Str::make('arrival_contact'),
            Str::make('payment_status'),
            Str::make('departure_contact'),
            Str::make('payment_method'),
            Str::make('created_by'),
            Str::make('updated_by'),
            Str::make('insurance_provider'),
            Str::make('liability_waiver_accepted_at'),

            DateTime::make('createdAt')->sortable()->readOnly(),
            DateTime::make('updatedAt')->sortable()->readOnly(),

            BelongsTo::make('customer')->type('users'),
            BelongsTo::make('vehicleType'),
            BelongsTo::make('company'),
            BelongsTo::make('pilote'),
            BelongsTo::make('country'),
            BelongsTo::make('truckTrip'),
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
            Scope::make('pilote'),
            Scope::make('vehicle'),
            Scope::make('transportType'),
            Scope::make('vehicleType'),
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
