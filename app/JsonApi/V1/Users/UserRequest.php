<?php

namespace App\JsonApi\V1\Users;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class UserRequest extends ResourceRequest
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
            'name' => ['required', 'string'],
            'email' => ['required', 'string'],
            'phone' => ['required', 'string'],
            'code' => ['required', 'string'],
            'password' => ['required', 'string'],
            'iso_code' => ['required', 'string'],
            'device_token' => ['nullable', 'string'],
            'phone_verified_at' => ['nullable', 'date'],
            'email_verified_at' => ['nullable', 'date'],
            'google_id' => ['nullable', 'string'],
        ];
    }

}
