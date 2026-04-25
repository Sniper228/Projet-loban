<?php

namespace App\JsonApi\V1\Users;

use App\Models\User;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property User $resource
 */
class UserResource extends JsonApiResource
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
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'password' => $this->resource->password,
            'iso_code' => $this->resource->iso_code,
            'device_token' => $this->resource->device_token,
            'phone_verified_at' => $this->resource->phone_verified_at,
            'email_verified_at' => $this->resource->email_verified_at,
            'google_id' => $this->resource->google_id,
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
            $this->relation('pilotes'),
            $this->relation('transports'),
            $this->relation('companies'),
            $this->relation('driverContracts'),
            $this->relation('transactions')
        ];
    }

}
