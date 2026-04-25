<?php

namespace App\Http\Controllers\Api;

use App\Http\Traits\TraitResponse;
use App\Models\TruckTrip;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class EstimateTruckTripPriceController extends Controller
{
    use TraitResponse;
    
    public function __invoke(Request $request)
    {
        try {
            $data = Validator::make($request->all(), [
                'weight' => 'required|numeric|min:0.01', 
                'corridor_id' => 'nullable|exists:corridors,id',
                'is_return_trip' => 'nullable|boolean',
            ])->validate();

            $params = [
                'is_return_trip' => $data['is_return_trip'] ?? false,
            ];

            if (isset($data['corridor_id'])) {
                $params['corridor_id'] = $data['corridor_id'];
            }

            $estimates = TruckTrip::withEstimatedPriceForWeight(
                $data['weight'],
                $params
            );

            return $this->ResponseSuccess('succes', $estimates);

        } catch (\Throwable $th) {
            return $this->ResponseServerError('Server error !', $th->getMessage());
        }
    }
}

