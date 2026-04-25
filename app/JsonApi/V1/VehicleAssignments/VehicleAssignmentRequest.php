<?php

namespace App\JsonApi\V1\VehicleAssignments;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class VehicleAssignmentRequest extends ResourceRequest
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
            'vehicle_id' => ['required', 'string'],
            'pilote_id' => ['required', 'string'],
            'company_id' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date'],
            'status' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'company' => JsonApiRule::toOne(),
            'pilote' => JsonApiRule::toOne(),
            'vehicle' => JsonApiRule::toOne(),

        ];
    }

}
