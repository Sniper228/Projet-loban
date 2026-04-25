<?php

namespace App\JsonApi\V1\Companies;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class CompanyRequest extends ResourceRequest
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
            'comission_percentage' => ['required', 'string'],
            'name' => ['required', 'string'],
            'address' => ['required', 'string'],
            'contact' => ['required', 'string'],
            'logo' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'main' => ['required', 'boolean'],
            'code' => ['required', 'string'],
            'city' => ['required', 'string'],
            'state' => ['required', 'string'],
            'country_id' => ['required', 'integer'],
            'cash_payment_blocked' => ['required', 'boolean'],
            'minimum_wallet_balance' => ['required', 'numeric'],
            'wallet_warning_threshold' => ['required', 'numeric'],
            'business_registration_number' => ['required', 'string'],
            'business_registration_date' => ['required', 'date'],
            'economic_operator_card_number' => ['required', 'string'],
            'economic_operator_card_expiry_date' => ['required', 'date'],
            'responsible_person_name' => ['required', 'string'],
            'responsible_person_identity_number' => ['required', 'string'],
            'responsible_person_identity_type' => ['required', 'string'],
            'responsible_person_identity_expiry_date' => ['required', 'date'],
            'tax_identification_number' => ['required', 'string'],
            'vat_number' => ['required', 'string'],
            'legal_form' => ['required', 'string'],
            'status' => ['required', 'string'],
            'is_active' => ['required', 'boolean'],
            'documents_validated' => ['required', 'boolean'],
            'documents_validation_date' => ['required', 'date'],
            'validator_id' => ['required', 'integer'],
            'description' => ['required', 'string'],
            'comments' => ['required', 'string'],
            'status_history' => ['required', 'string'],
            'website' => ['required', 'string'],
            'phone_secondary' => ['required', 'string'],
            'email_secondary' => ['required', 'string'],
        ];
    }

}
