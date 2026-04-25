<?php

namespace App\JsonApi\V1\PricingRuleTemplates;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class PricingRuleTemplateRequest extends ResourceRequest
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
            'label' => ['required', 'string'],
            'description' => ['required', 'string'],
            'condition' => ['required', 'string'],
        ];
    }

}
