<?php

namespace App\JsonApi\V1\Transports;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class TransportRequest extends ResourceRequest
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
            'customer_id' => ['required', 'string'],
            'company_id' => ['required', 'string'],
            'pilote_id' => ['required', 'string'],
            'country_id' => ['required', 'string'],
            'departure_address' => ['required', 'string'],
            'arrival_address' => ['required', 'string'],
            'distance' => ['required', 'integer'],
            'weight' => ['required', 'integer'],
            'total_price' => ['required', 'numeric'],
            'rules_applied' => ['required', 'string'],
            'transport_type' => ['required', 'string'],
            'status' => ['required', 'string'],
            'note' => ['nullable', 'string'],
            'departure_latitute' => ['required', 'numeric'],
            'departure_longitude' => ['required', 'numeric'],
            'arrival_latitute' => ['required', 'numeric'],
            'arrival_longitude' => ['required', 'numeric'],
            'title' => ['nullable', 'string'],
            'assistance_count' => ['nullable', 'integer'],
            'reference' => ['nullable', 'string'],
            'code' => ['nullable', 'string'],
            'fragile' => ['nullable', 'boolean'],
            'floor' => ['nullable', 'integer'],
            'commission' => ['nullable', 'numeric'],
            'vehicle_type_id' => ['nullable', 'string'],
            'truck_trip_id' => ['nullable', 'string'],
            'accepted_at' => ['nullable', 'date'],
            'progressed_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date'],
            'canceled_at' => ['nullable', 'date'],
            'payment_status' => ['nullable', 'string'],
            'payment_processed_at' => ['nullable', 'date'],
            'payment_failed_at' => ['nullable', 'date'],
            'payment_error' => ['nullable', 'string'],
            'arrival_contact' => ['nullable', 'string'],
            'departure_contact' => ['nullable', 'string'],
            'payment_method' => ['nullable', 'string'],
            'created_by' => ['nullable', 'string'],
            'updated_by' => ['nullable', 'string'],
            'insurance_provider' => ['nullable', 'string'],
            'liability_waiver_accepted_at' => ['nullable', 'date'],
        ];
    }

}
