<?php

namespace App\JsonApi\V1\TruckTrips;

use App\Models\TruckTrip;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property TruckTrip $resource
 */
class TruckTripResource extends JsonApiResource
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
            'departure_date' => $this->resource->departure_date,
            'arrival_date' => $this->resource->arrival_date,
            'total_capacity_kg' => $this->resource->total_capacity_kg,
            'available_capacity_kg' => $this->resource->available_capacity_kg,
            'is_return_trip' => $this->resource->is_return_trip,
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
            $this->relation('vehicle'),
            $this->relation('vehicleType'),
            $this->relation('company'),
            $this->relation('corridor'),
            $this->relation('truck'),
            $this->relation('stops'),
            $this->relation('bookings')
        ];
    }

}
