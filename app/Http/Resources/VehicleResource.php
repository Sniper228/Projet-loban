<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'brand' => $this->brand,
            'model' => $this->model,
            'type' => $this->type,
            'capacity' => $this->capacity,
            'registration_number' => $this->registration_number,
            'year' => $this->year,
            'color' => $this->color,
            'mileage' => $this->mileage,
            'vehicle_type' => new VehicleTypeResource($this->whenLoaded('vehicleType')),
        ];
    }
}
