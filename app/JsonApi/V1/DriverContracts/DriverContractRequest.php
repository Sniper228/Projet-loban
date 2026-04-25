<?php

namespace App\JsonApi\V1\DriverContracts;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class DriverContractRequest extends ResourceRequest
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
            'status' => ['required', 'string'],
            'notes' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'pilote' => JsonApiRule::toOne(),
            'company' => JsonApiRule::toOne(),
        ];
    }

}
