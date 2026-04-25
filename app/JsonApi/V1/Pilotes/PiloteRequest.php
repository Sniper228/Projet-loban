<?php

namespace App\JsonApi\V1\Pilotes;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class PiloteRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        return [

            'full_name' => ['required', 'string'],
            'email' => ['required', 'string'],
            'code' => ['nullable', 'string'],
            'phone' => ['required', 'string'],

            'address' => ['nullable', 'string'],
            'birth_date' => ['nullable', 'date'],

            'license_number' => ['nullable', 'string'],
            'license_obtained_date' => ['nullable', 'date'],
            'license_expiry_date' => ['nullable', 'date'],
            'license_type' => ['nullable', 'string'],

            'identity_card_number' => ['nullable', 'string'],
            'identity_document_type' => ['nullable', 'string'],
            'identity_card_expiry_date' => ['nullable', 'date'],

            'professional_card_number' => ['nullable', 'string'],
            'professional_card_expiry_date' => ['nullable', 'date'],

            'status' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'documents_validated' => ['nullable', 'boolean'],
            'documents_validation_date' => ['nullable', 'date'],
            'validator_id' => ['nullable', 'string'],

            'comments' => ['nullable', 'string'],
            'status_history' => ['nullable', 'array'],
            'user' => JsonApiRule::toOne(),
            'company' => JsonApiRule::toOne(),
            'piloteInvitation' => JsonApiRule::toOne(),



        ];
    }

}
