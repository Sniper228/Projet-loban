<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            'tx_reference' => $this->tx_reference,
            'identifier' => $this->identifier,
            'payment_reference' => $this->payment_reference,
            'phone_number' => $this->phone_number,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'paid_at' => $this->paid_at,
            'status' => $this->status,
            'external_transaction_id' => $this->external_transaction_id,
            'owner_type' => $this->owner_type,
            'owner_id' => $this->owner_id,
            'user_id' => $this->user_id,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }
}
