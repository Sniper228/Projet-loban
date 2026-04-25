<?php

namespace App\JsonApi\V1\DriverContracts;

use App\Models\DriverContract;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property DriverContract $resource
 */
class DriverContractResource extends JsonApiResource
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
            'status' => $this->resource->status,
            'notes' => $this->resource->notes,
            'start_date' => $this->resource->start_date,
            'end_date' => $this->resource->end_date,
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
            $this->relation('pilote'),
            $this->relation('company'),
            $this->relation('transports'),
        ];
    }

}
