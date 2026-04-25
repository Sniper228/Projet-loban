<?php

namespace App\JsonApi\V1\Users;

use App\Models\User;
use LaravelJsonApi\Eloquent\Schema;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;


class UserSchema extends Schema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = User::class;
    protected bool $selfLink = false;
    public function includePaths(): iterable
    {
        return [
            'pilotes',
            'driverContracts',
            'transports',
            'transactions',
            'companies',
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
            Str::make('email'),
            Str::make('phone'),
            Str::make('code'),
            Str::make('password'),
            Str::make('iso_code'),
            Str::make('device_token'),
            DateTime::make('phone_verified_at'),
            DateTime::make('email_verified_at'),
            Str::make('google_id'),
            Str::make('iso_code'),
            DateTime::make('createdAt')->sortable()->readOnly(),
            DateTime::make('updatedAt')->sortable()->readOnly(),

            HasMany::make('pilotes'),
            HasMany::make('driverContracts'),
            HasMany::make('transports'),
            HasMany::make('transactions'),
            HasMany::make('companies'),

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
