<?php

namespace App\JsonApi\V1\Vehicles;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class VehicleRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            // @TODO
            'company_id' => ['required', 'string'],
            'capacity' => ['required', 'integer'],
            'vehicle_type_id' => ['required', 'string'],
            'registration_number' => ['required', 'string'],
            'model' => ['required', 'string'],
            'year' => ['required', 'integer'],
            'type' => ['required', 'string'],
            'color' => ['required', 'string'],
            'brand' => ['required', 'string'],
            'mileage' => ['required', 'integer']
        ];
    }

}
