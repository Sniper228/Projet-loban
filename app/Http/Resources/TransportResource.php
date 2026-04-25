<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Http\Resources\PiloteResource;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\CustomerResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TransportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'insurance_provider' => $this->insurance_provider,
            'liability_waiver_accepted_at' => $this->liability_waiver_accepted_at,
            'insurance_certificate' => $this->getFirstMediaUrl("insurance_certificate"),
            'transport_type' => $this->transport_type,
            'payment_method' => $this->payment_method,
            'code' => $this->code,
            'floor' => $this->floor,
            'image' => $this->getFirstMediaUrl("proof"),
            'fragile' => $this->fragile,
            'departure_address' => $this->departure_address,
            'arrival_address' => $this->arrival_address,
            'departure_latitude' => $this->departure_latitute,
            'departure_longitude' => $this->departure_longitude,
            'arrival_latitude' => $this->arrival_latitute,
            'arrival_longitude' => $this->arrival_longitude,
           // 'corridor' => new CorridorResource($this->whenLoaded('corridor')),
            'rules_applied' => $this->rules_applied,
            'departure_contact' => $this->departure_contact,
            'arrival_contact' => $this->arrival_contact,
            'approximate_eight' => $this->weight,
            'distance' => $this->calculerDistanceKm(),
            'note' => $this->note,
            'assistance_count' => $this->assistance_count,
            'total_price' => $this->total_price,
            'status' => $this->status,
            'accepted_at' => $this->accepted_at,
            'progressed_at' => $this->progressed_at,
            'completed_at' => $this->completed_at,
            'canceled_at' => $this->canceled_at,
            'created_at' => $this->created_at,
            'vehicle_type' => new VehicleTypeResource($this->whenLoaded('vehicleType')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'pilote' => new PiloteResource($this->whenLoaded('pilote')),
        ];
    }
}
