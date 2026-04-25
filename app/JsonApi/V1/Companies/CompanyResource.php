<?php

namespace App\JsonApi\V1\Companies;

use App\Models\Company;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Company $resource
 */
class CompanyResource extends JsonApiResource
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
            'commission_percentage' => $this->resource->commission_percentage,
            'name' => $this->resource->name,
            'address' => $this->resource->address,
            'logo' => $this->resource->logo,
            'slug' => $this->resource->slug,
            'main' => $this->resource->main,
            'code' => $this->resource->code,
            'city' => $this->resource->city,
            'state' => $this->resource->state,
            'country_id' => $this->resource->country_id,
            'cash_payment_blocked' => $this->resource->cash_payment_blocked,
            'minimum_wallet_balance' => $this->resource->minimum_wallet_balance,
            'wallet_warning_threshold' => $this->resource->wallet_warning_threshold,
            'business_registration_number' => $this->resource->business_registration_number,
            'business_registration_date' => $this->resource->business_registration_date,
            'economic_operator_card_number' => $this->resource->economic_operator_card_number,
            'economic_operator_card_expiry_date' => $this->resource->economic_operator_card_expiry_date,
            'responsible_person_name' => $this->resource->responsible_person_name,
            'responsible_person_identity_number' => $this->resource->responsible_person_identity_number,
            'responsible_person_identity_type' => $this->resource->responsible_person_identity_type,
            'responsible_person_identity_expiry_date' => $this->resource->responsible_person_identity_expiry_date,
            'tax_identification_number' => $this->resource->tax_identification_number,
            'vat_number' => $this->resource->vat_number,
            'legal_form' => $this->resource->legal_form,
            'status' => $this->resource->status,
            'is_active' => $this->resource->is_active,
            'documents_validated' => $this->resource->documents_validated,
            'documents_validation_date' => $this->resource->documents_validation_date,
            'validator_id' => $this->resource->validator_id,
            'description' => $this->resource->description,
            'comments' => $this->resource->comments,
            'status_history' => $this->resource->status_history,
            'website' => $this->resource->website,
            'phone_secondary' => $this->resource->phone_secondary,
            'email_secondary' => $this->resource->email_secondary,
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
            $this->relation('country'),
            $this->relation('vehicles'),
            $this->relation('transports'),
            $this->relation('driverContracts'),
            $this->relation('pilotes'),
            $this->relation('truckTrips'),
            $this->relation('tariffRules'),
            $this->relation('agencyVehicleSettings'),
            $this->relation('agencyPricingRules'),
            $this->relation('members'),
            $this->relation('activeDrivers'),
            $this->relation('withdrawals'),
            $this->relation('transactions'),
            $this->relation('wallet'),
        ];
    }

}
