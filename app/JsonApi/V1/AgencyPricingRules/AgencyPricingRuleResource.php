<?php

namespace App\JsonApi\V1\AgencyPricingRules;

use App\Models\AgencyPricingRule;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property AgencyPricingRule $resource
 */
class AgencyPricingRuleResource extends JsonApiResource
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
            'agency_id' => $this->resource->agency_id,
            'vehicle_type_id' => $this->resource->vehicle_type_id,
            'pricing_rule_template_id' => $this->resource->pricing_rule_template_id,
            'value' => $this->resource->value,
            'value_type' => $this->resource->value_type,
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
            $this->relation('vehicleType'),
            $this->relation('pricingRuleTemplate')
        ];
    }

}
