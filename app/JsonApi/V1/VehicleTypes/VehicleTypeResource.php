<?php

namespace App\JsonApi\V1\VehicleTypes;

use App\Models\VehicleType;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property VehicleType $resource
 */
class VehicleTypeResource extends JsonApiResource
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
            'description' => $this->resource->description,
            'icon' => $this->resource->icon,
            'status' => $this->resource->status,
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
            $this->relation('vehicles'),
            $this->relation('agencyPricingRules'),
            $this->relation('agencyVehicleSettings'),
        ];
    }

}
