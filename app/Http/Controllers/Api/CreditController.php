<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Traits\TraitResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Services\PaymentService;

class CreditController extends Controller
{
    use TraitResponse;

    public function __invoke(Request $request)
    {
        try {
            $user = $request->user();
            $data = $request->all();
            $paymentService = new PaymentService($data['code'], $data['network']);
            $result = $paymentService->initializePayment([
                'amount' => $data['amount'],
                'phone' => $data['phone'],
                'firstname' => $user->name ?? null,
                'lastname' => 'Mr/Mme',
                'owner_type' => \App\Models\User::class,
                'owner_id' => $user->id,
                'user_id' => Auth::id() ?? null,
            ]);


            return $result;
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Server error !', $th->getMessage());

        }
    }
}
