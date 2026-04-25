<?php

namespace App\JsonApi\V1\TariffRules;

use App\Models\TariffRule;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property TariffRule $resource
 */
class TariffRuleResource extends JsonApiResource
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
            'corridor_id' => $this->resource->corridor_id,
            'min_weight' => $this->resource->min_weight,
            'max_weight' => $this->resource->max_weight,
            'price_per_kg' => $this->resource->price_per_kg,
            'base_price' => $this->resource->base_price,
            'extra_fee' => $this->resource->extra_fee,
            'is_return_rate' => $this->resource->is_return_rate,
            'is_active' => $this->resource->is_active,
            'company_id' => $this->resource->company_id,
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
            $this->relation('corridor'),
            $this->relation('company'),
        ];
    }

}
