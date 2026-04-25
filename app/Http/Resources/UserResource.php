<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $wallets = [];

        // Wallet principal de l'utilisateur
        if ($this->wallet) {
            $wallets[] = [
                'type' => 'user',
                'balance' => $this->wallet->balance,
            ];
        }

        // // Wallet du pilote si applicable
        // if ($this->pilote && $this->pilote->wallet) {
        //     $wallets[] = [
        //         'type' => 'pilote',
        //         'balance' => $this->pilote->wallet->balance,
        //     ];
        // }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'email' => $this->email,
            'phone' => $this->phone,
            'wallets' => $wallets,
            'email_verified' => $this->email_verified,
            'phone_verified' => $this->phone_verified,
            'roles' => $this->getRoleNames(),
        ];
    }
}
