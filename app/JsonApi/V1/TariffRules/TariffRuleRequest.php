<?php

namespace App\JsonApi\V1\TariffRules;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class TariffRuleRequest extends ResourceRequest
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
            'min_weight' => ['required', 'integer'],
            'max_weight' => ['required', 'integer'],
            'price_per_kg' => ['required', 'numeric'],
            'base_price' => ['required', 'numeric'],
            'extra_fee' => ['required', 'numeric'],
            'is_return_rate' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'corridor' => JsonApiRule::toOne(),
            'company' => JsonApiRule::toOne(),
        ];
    }

}
