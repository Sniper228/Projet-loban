<?php

namespace App\JsonApi\V1\Pilotes;

use App\Models\Pilote;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Pilote $resource
 */
class PiloteResource extends JsonApiResource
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
            'full_name' => $this->resource->full_name,
            'email' => $this->resource->email,
            'code' => $this->resource->code,
            'phone' => $this->resource->phone,
         
            'address' => $this->resource->address,
            'birth_date' => $this->resource->birth_date,

            'license_number' => $this->resource->license_number,
            'license_obtained_date' => $this->resource->license_obtained_date,
            'license_expiry_date' => $this->resource->license_expiry_date,
            'license_type' => $this->resource->license_type,

            'identity_card_number' => $this->resource->identity_card_number,
            'identity_document_type' => $this->resource->identity_document_type,
            'identity_card_expiry_date' => $this->resource->identity_card_expiry_date,
            'professional_card_number' => $this->resource->professional_card_number,
            'professional_card_expiry_date' => $this->resource->professional_card_expiry_date,

            'status' => $this->resource->status,
            'is_active' => $this->resource->is_active,
            'documents_validated' => $this->resource->documents_validated,
            'documents_validation_date' => $this->resource->documents_validation_date,
            'validator_id' => $this->resource->validator_id,

            'comments' => $this->resource->comments,
            'status_history' => $this->resource->status_history,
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
            $this->relation('user'),
            $this->relation('company'),
            $this->relation('piloteInvitation'),
            $this->relation('transports'),
            $this->relation('vehicleAssignments'),
            $this->relation('currentVehicle')
        ];
    }

}
