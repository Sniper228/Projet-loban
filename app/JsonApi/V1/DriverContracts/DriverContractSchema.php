<?php

namespace App\JsonApi\V1\DriverContracts;

use App\Models\DriverContract;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\Scope;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

class DriverContractSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = DriverContract::class;

    public function includePaths(): iterable
    {
        return [
            'pilote',
            'company',
            'transports',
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
            Str::make('status'),
            Str::make('notes'),
            DateTime::make('start_date'),
            DateTime::make('end_date'),

            DateTime::make('createdAt')->readOnly(),
            DateTime::make('updatedAt')->readOnly(),

            BelongsTo::make('pilote'),
            BelongsTo::make('company'),
            HasMany::make('transports'),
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
