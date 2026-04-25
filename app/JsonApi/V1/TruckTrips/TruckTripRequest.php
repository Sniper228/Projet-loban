<?php

namespace App\JsonApi\V1\TruckTrips;

use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class TruckTripRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
           
            'departure_date' => ['required', 'date'],
            'arrival_date' => ['required', 'date'],
            'total_capacity_kg' => ['required', 'integer'],
            'available_capacity_kg' => ['required', 'integer'],
            'is_return_trip' => ['required', 'boolean'],
            'status' => ['required', 'string'],
            'corridor' => JsonApiRule::toOne(),
            'vehicleType' => JsonApiRule::toOne(),
            'company' => JsonApiRule::toOne(),
            'vehicle' => JsonApiRule::toOne(),
        ];
    }

}
