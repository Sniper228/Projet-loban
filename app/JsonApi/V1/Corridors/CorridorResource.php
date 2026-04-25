<?php

namespace App\JsonApi\V1\Corridors;

use App\Models\Corridor;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Corridor $resource
 */
class CorridorResource extends JsonApiResource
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
            'destination_country_id' => $this->resource->destination_country_id,
            'destination_city' => $this->resource->destination_city,
            'name' => $this->resource->name,
            'origin_country_id' => $this->resource->origin_country_id,
            'origin_city' => $this->resource->origin_city,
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
            $this->relation('originCountry'),
            $this->relation('destinationCountry'),
            $this->relation('segments'),
            $this->relation('truckTrips'),
            $this->relation('tariffRules'),
        ];
    }

}
