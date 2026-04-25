<?php

namespace App\JsonApi\V1\AgencyPricingRules;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class AgencyPricingRuleRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
         
            'agency_id' => ['required', 'string'],
            'vehicle_type_id' => ['required', 'string'],
            'pricing_rule_template_id' => ['required', 'string'],
            'value' => ['required', 'numeric'],
            'value_type' => ['required', 'string'],
            'vehicleType' => JsonApiRule::toOne(),
            'pricingRuleTemplate' => JsonApiRule::toOne(),
        ];
    }

}
