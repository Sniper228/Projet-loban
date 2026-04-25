<?php

namespace App\JsonApi\V1\VehicleAssignments;

use App\Models\VehicleAssignment;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property VehicleAssignment $resource
 */
class VehicleAssignmentResource extends JsonApiResource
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
            'vehicle_id' => $this->resource->vehicle_id,
            'pilote_id' => $this->resource->pilote_id,
            'company_id' => $this->resource->company_id,
            'start_date' => $this->resource->start_date,
            'end_date' => $this->resource->end_date,
            'status' => $this->resource->status,
            'notes' => $this->resource->notes,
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
            $this->relation('vehicle'),
            $this->relation('pilote'),
            $this->relation('company'),
        ];
    }

}
