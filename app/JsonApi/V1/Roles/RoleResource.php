<?php

namespace App\JsonApi\V1\Roles;

use App\Models\Role;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Role $resource
 */
class RoleResource extends JsonApiResource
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
            'name' => $this->resource->name,
            'guard_name'=> $this->resource->guard_name,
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
            $this->relation('company'),
            $this->relation('permissions'),
        ];
    }

}
