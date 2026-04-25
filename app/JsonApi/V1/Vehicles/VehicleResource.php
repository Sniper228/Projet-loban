<?php

namespace App\JsonApi\V1\Vehicles;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Vehicle $resource
 */
class VehicleResource extends JsonApiResource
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
            'company_id' => $this->resource->company_id,
            'capacity' => $this->resource->capacity,
            'vehicle_type_id' => $this->resource->vehicle_type_id,
            'registration_number' => $this->resource->registration_number,
            'model' => $this->resource->model,
            'year' => $this->resource->year,
            'type' => $this->resource->type,
            'color' => $this->resource->color,
            'brand' => $this->resource->brand,
            'mileage' => $this->resource->mileage,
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
             $this->relation('vehicleType'),
        ];
    }

}
