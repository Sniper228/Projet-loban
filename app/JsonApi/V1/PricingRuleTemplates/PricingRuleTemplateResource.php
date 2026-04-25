<?php

namespace App\JsonApi\V1\PricingRuleTemplates;

use App\Models\PricingRuleTemplate;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property PricingRuleTemplate $resource
 */
class PricingRuleTemplateResource extends JsonApiResource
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
            'label' => $this->resource->label,
            'description' => $this->resource->description,
            'condition' => $this->resource->condition,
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
            // @TODO
        ];
    }

}
