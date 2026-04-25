<?php

namespace App\Http\Controllers\Api;

use App\Http\Traits\TraitResponse;
use App\Models\Company;
use App\Models\Country;
use App\Models\Transport;
use Illuminate\Http\Request;
use App\Rules\ActiveCountryCode;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class EstimatePriceController extends Controller
{
    use TraitResponse;
    public function __invoke(Request $request)
    {

        try {
            $data = Validator::make($request->all(), [
                'vehicle_id' => 'required|exists:vehicle_types,id',
                'country_code' => ['required', 'string', new ActiveCountryCode],
                'from_lat' => 'required|numeric',
                'from_lng' => 'required|numeric',
                'to_lat' => 'required|numeric',
                'to_lng' => 'required|numeric',
                'assistance' => 'nullable|numeric',
                'fragile' => 'nullable|boolean',
                'floor' => 'nullable|integer',
            ])->validate();


            $country = Country::where('code', $data['country_code'])->first();

            if (!$country) {
                return response()->json([
                    'status' => false,
                    'message' => 'Pays non trouvé pour le code: ' . $data['country_code']
                ], 404);
            }

            $now = now()->setTimezone($country->timezone);
            $is_night = $now->hour >= 18;

            $distance = Transport::distantceInKm(
                $data['from_lat'],
                $data['from_lng'],
                $data['to_lat'],
                $data['to_lng'],
            );
            $estimates = Company::withEstimatedPriceForVehiclePrime(
                $data['vehicle_id'],
                [
                    'distance' => $distance,
                    'is_night' => $is_night,
                    'assistance_people' => $data['assistance'] ?? 0,
                    'fragile' => $data['fragile'] ?? false,
                    'floor' => $data['floor'] ?? 0,
                    'country' => $country,
                ]
            );


            return $this->ResponseSuccess('succes', $estimates);

        } catch (\Throwable $th) {
            return $this->ResponseServerError('Server error !', $th->getMessage());
        }
    }
}
