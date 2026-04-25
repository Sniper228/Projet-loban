<?php

namespace App\JsonApi\V1\VehicleTypes;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class VehicleTypeRequest extends ResourceRequest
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
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string'],
            'status' => ['required', 'string']
        ];
    }

}
