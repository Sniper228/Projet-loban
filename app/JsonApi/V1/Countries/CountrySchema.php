<?php

namespace App\JsonApi\V1\Countries;

use App\Models\Country;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\Boolean;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

class CountrySchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = Country::class;

        public function includePaths(): iterable
        {
            return [
                'companies',
                'users',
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
            Str::make('code_alpha3'),
            Str::make('currency_code'),
            Str::make('phone_prefix'),
            Str::make('timezone'),
            Boolean::make('is_active'),

            DateTime::make('createdAt')->readOnly(),
            DateTime::make('updatedAt')->readOnly(),

            HasMany::make('companies'),
            HasMany::make('users'),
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
