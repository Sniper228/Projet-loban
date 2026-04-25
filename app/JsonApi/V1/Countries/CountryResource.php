<?php

namespace App\JsonApi\V1\Countries;

use App\Models\Country;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Country $resource
 */
class CountryResource extends JsonApiResource
{

    /**
     * Get the resource's attributes.
     *
     * @param Request|null $request
     * @return iterable
     */
    public function attributes($request): iterable
    {
        return [
            'created_at' => $this->resource->created_at,
            'name' => $this->resource->name,
            'code' => $this->resource->code,
            'code_alpha3' => $this->resource->code_alpha3,
            'currency_code' => $this->resource->currency_code,
            'phone_prefix' => $this->resource->phone_prefix,
            'timezone' => $this->resource->timezone,
            'is_active' => $this->resource->is_active,
            'updated_at' => $this->resource->updated_at,
        ];
    }

    /**
     * Get the resource's relationships.
     *
     * @param Request|null $request
     * @return iterable
     */
    public function relationships($request): iterable
    {
        return [
            // @TODO
            $this->relation('companies'),
            $this->relation('users'),
        ];
    }

}
