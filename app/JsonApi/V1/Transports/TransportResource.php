<?php

namespace App\JsonApi\V1\Transports;

use App\Models\Transport;
use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property Transport $resource
 */
class TransportResource extends JsonApiResource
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
            'customer_id' => $this->resource->customer_id,
            'company_id' => $this->resource->company_id,
            'pilote_id' => $this->resource->pilote_id,
            'country_id' => $this->resource->country_id,
            'departure_address' => $this->resource->departure_address,
            'arrival_address' => $this->resource->arrival_address,
            'distance' => $this->resource->distance,
            'weight' => $this->resource->weight,
            'total_price' => $this->resource->total_price,
            'rules_applied' => $this->resource->rules_applied,
            'transport_type' => $this->resource->transport_type,
            'status' => $this->resource->status,
            'note' => $this->resource->note,
            'departure_latitute' => $this->resource->departure_latitute,
            'departure_longitude' => $this->resource->departure_longitude,
            'arrival_latitute' => $this->resource->arrival_latitute,
            'arrival_longitude' => $this->resource->arrival_longitude,
            'title' => $this->resource->title,
            'assistance_count' => $this->resource->assistance_count,
            'reference' => $this->resource->reference,
            'code' => $this->resource->code,
            'fragile' => $this->resource->fragile,
            'floor' => $this->resource->floor,
            'commission' => $this->resource->commission,
            'vehicle_type_id' => $this->resource->vehicle_type_id,
            'truck_trip_id' => $this->resource->truck_trip_id,
            'accepted_at' => $this->resource->accepted_at,
            'progressed_at' => $this->resource->progressed_at,
            'completed_at' => $this->resource->completed_at,
            'canceled_at' => $this->resource->canceled_at,
            'payment_status' => $this->resource->payment_status,
            'payment_processed_at' => $this->resource->payment_processed_at,
            'payment_failed_at' => $this->resource->payment_failed_at,
            'payment_error' => $this->resource->payment_error,
            'arrival_contact' => $this->resource->arrival_contact,
            'departure_contact' => $this->resource->departure_contact,
            'payment_method' => $this->resource->payment_method,
            'created_by' => $this->resource->created_by,
            'updated_by' => $this->resource->updated_by,
            'insurance_provider' => $this->resource->insurance_provider,
            'liability_waiver_accepted_at' => $this->resource->liability_waiver_accepted_at,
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
            $this->relation('customer'),
            $this->relation('vehicleType'),
            $this->relation('company'),
            $this->relation('pilote'),
            $this->relation('country'),
            $this->relation('truckTrip')
        ];
    }

}
