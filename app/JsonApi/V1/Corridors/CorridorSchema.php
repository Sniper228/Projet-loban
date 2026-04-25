<?php

namespace App\JsonApi\V1\Corridors;

use App\Models\Corridor;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Number;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

class CorridorSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = Corridor::class;

        public function includePaths(): iterable
        {
            return [
                'originCountry',
                'destinationCountry',
                'segments',
                'truckTrips',
                'tariffRules',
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
        Str::make('origin_country_id'),
        Str::make('origin_city'),
        Str::make('destination_country_id'),
        Str::make('destination_city'),

        DateTime::make('createdAt')->sortable()->readOnly(),
        DateTime::make('updatedAt')->sortable()->readOnly(),

        BelongsTo::make('originCountry')->type('countries'),
        BelongsTo::make('destinationCountry')->type('countries'),
        HasMany::make('segments'),
        HasMany::make('truckTrips'),
        HasMany::make('tariffRules'),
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
