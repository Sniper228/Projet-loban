<?php

namespace App\Http\Requests;

use App\Models\User;
use Orion\Http\Requests\Request;
use Illuminate\Support\Facades\Auth;

class TransportRequest extends Request
{
    public function commonRules(): array
    {
        return [];
    }

    public function storeRules(): array
    {
        return [
            'title' => 'nullable',
            'truck_trip_id' => 'nullable|exists:truck_trips,id',
            'payment_method' => 'required|in:cash_on_delivery,online',
            'status' => 'nullable',
            'company_id' => 'nullable',
            'weight' => 'nullable',
            'country_id' => 'nullable',
            'vehicle_type_id' => 'nullable',
            'departure_address' => 'nullable',
            'arrival_address' => 'nullable',
            'departure_contact' => 'nullable',
            'arrival_contact' => 'nullable',
            'departure_latitute' => 'nullable',
            'departure_longitude' => 'nullable',
            'arrival_latitute' => 'nullable',
            'arrival_longitude' => 'nullable',
            'distance' => 'nullable',
            'note' => 'nullable',
            'floor' => 'nullable',
            'assistance' => 'nullable',
            'assistance_count' => 'nullable',
            'total_price' => 'nullable',
            'rules_applied' => 'nullable|array',
            'rules_applied.*.condition' => 'nullable|string',
            'rules_applied.*.label' => 'nullable|string',
            'rules_applied.*.description' => 'nullable|string',
            'rules_applied.*.value_applied' => 'nullable|numeric',
            'rules_applied.*.value_type' => 'nullable|string',
            'rules_applied.*.value_type_label' => 'nullable|string',
            'rules_applied.*.raw_value' => 'nullable|numeric',
            'transport_type' => 'nullable|in:fret,urban',
            'insurance_provider' => 'nullable|in:company,client,none',
            'liability_waiver_accepted_at' => 'nullable|date',
            'pilote_id' => [
                'nullable',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $user = User::find($value);
                    if (!$user || !$user->hasRole('pilote')) {
                        $fail("L'utilisateur sélectionné pour $attribute doit avoir le rôle 'pilote'.");
                    }
                },
            ],
        ];
    }

    public function updateRules(): array
    {
        return [
            'title' => 'sometimes',
            'payment_method' => 'sometimes|in:cash_on_delivery,online',
            'status' => [
                'sometimes',
                'in:accepted,canceled,in progress,completed',
                function ($attribute, $value, $fail) {
                    if ($value === 'canceled') {
                        $user = Auth::guard('sanctum')->user();
                        $transport = \App\Models\Transport::find(request()->route('transport'));

                        if (!$transport || $transport->customer_id !== $user->id) {
                            $fail('Seul le client peut annuler cette course.');
                        }
                    }
                },
            ],
            'company_id' => 'sometimes',
            'vehicle_type_id' => 'sometimes',
            'departure_address' => 'sometimes',
            'arrival_address' => 'sometimes',
            'departure_latitute' => 'sometimes',
            'departure_longitude' => 'sometimes',
            'arrival_latitute' => 'sometimes',
            'arrival_longitude' => 'sometimes',
            'distance' => 'sometimes',
            'note' => 'sometimes',
            'floor' => 'sometimes',
            'assistance' => 'sometimes',
            'assistance_count' => 'sometimes',
            'total_price' => 'sometimes',
            'pilote_id' => [
                'sometimes',
                'required_if:status,accepted',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    if (!$value) {
                        return;
                    }
                    $user = User::find($value);
                    if (!$user || !$user->hasRole('pilote')) {
                        $fail("Le pilote sélectionné n'est pas valide.");
                    }
                },
            ],
        ];
    }
}
