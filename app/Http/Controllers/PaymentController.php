<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Traits\TraitResponse;
use App\Http\Services\PaymentService;

class PaymentController extends Controller
{
    use TraitResponse;
    public function initialize(Request $request): JsonResponse
    {
        try {
            $paymentService = new PaymentService(
                $request->input('country'),
                $request->input('operator')
            );
            $result = $paymentService->initializePayment($request->validated());
            return $this->ResponseSuccess('success', $result);
        } catch (\Exception $e) {
            return $this->ResponseServerError('Error !', $e->getMessage());
        }
    }

    public function status(string $reference): JsonResponse
    {
        try {
            $transaction = \App\Models\Transaction::where('reference', $reference)->firstOrFail();
            $paymentService = new PaymentService(
                $transaction->country_code,
                $transaction->operator_code
            );
            $result = $paymentService->checkTransactionStatus($reference);

            return $this->ResponseSuccess('success', $result);
        } catch (\Exception $e) {
            return $this->ResponseServerError('Error !', $e->getMessage());
        }
    }
}
