<?php

namespace App\JsonApi\V1\Countries;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class CountryRequest extends ResourceRequest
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
            'code' => ['required', 'string'],
            'code_alpha3' => ['required', 'string'],
            'currency_code' => ['required', 'string'],
            'phone_prefix' => ['required', 'string'],
            'timezone' => ['required', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }

}
