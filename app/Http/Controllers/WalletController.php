<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Pilote;
use App\Models\Wallet;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Traits\TraitResponse;
use App\Http\Services\WalletService;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    use TraitResponse;

    public function __construct(private WalletService $walletService)
    {

    }

    // public function show(Request $request)
    // {
    //     $owner = $this->determineOwner($request);
    //     $wallet = $owner->wallet()->with([
    //         'transactions' => function ($q) {
    //             $q->latest()->limit(10);
    //         }
    //     ])->first();

    //     if (!$wallet) {
    //         $owner->createWalletIfNotExists();
    //         $wallet = $owner->wallet;
    //     }

    //     return response()->json([
    //         'wallet' => $wallet,
    //         'owner_info' => [
    //             'type' => get_class($owner),
    //             'name' => $this->getOwnerName($owner),
    //             'can_deposit' => $owner->canDeposit(),
    //             'can_withdraw' => $owner->canWithdraw()
    //         ]
    //     ]);
    // }

    public function deposit(Request $request)
    {
        // $request->validate([
        //     'amount' => 'required|numeric|min:100|max:1000000',
        //     'description' => 'nullable|string|max:255',
        //     'owner_type' => 'required|in:user,company,driver',
        //     'owner_id' => 'required|integer'
        // ]);

        try {
            $owner = $this->getOwnerById($request->owner_type, $request->owner_id);

            $wallet = $this->walletService->deposit(
                $owner,
                $request->amount,
                $request->description
            );

            return $this->ResponseSuccess("Dépôt effectué avec succès", []);
        } catch (Exception $e) {

            return $this->ResponseError($e->getMessage());

        }
    }

    public function requestWithdrawal(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|min:1000|max:500000',
            'payment_method' => 'required|in:bank_transfer,mobile_money,check,cash',
            'payment_details' => 'required|array',
            'payment_details.account_number' => 'required|string',
            'payment_details.account_name' => 'required|string',
            'reason' => 'nullable|string|max:500',
            'ownerable_type' => 'required|in:company,driver',
            'ownerable_id' => 'required|integer'
        ]);

        try {

            $owner = $this->getOwnerById($request->ownerable_type, $request->ownerable_id);

            $withdrawal = $this->walletService->requestWithdrawal(
                $owner,
                $request->amount,
                $request->payment_method,
                $request->payment_details
            );

            return response()->json([
                'success' => true,
                'message' => 'Demande de retrait créée avec succès',
                'withdrawal' => $withdrawal
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function transactions(Request $request)
    {
        $owner = $this->determineOwner($request);
        $wallet = $owner->wallet;

        if (!$wallet) {
            return response()->json(['transactions' => []]);
        }

        $transactions = $wallet->transactions()
            ->when($request->type, function ($q, $type) {
                return $q->where('type', $type);
            })
            ->when($request->from_date, function ($q, $date) {
                return $q->whereDate('created_at', '>=', $date);
            })
            ->when($request->to_date, function ($q, $date) {
                return $q->whereDate('created_at', '<=', $date);
            })
            ->paginate(20);

        return response()->json($transactions);
    }

    public function withdrawalHistory(Request $request)
    {
        $owner = $this->determineOwner($request);

        $withdrawals = $owner->withdrawalRequests()
            ->when($request->status, function ($q, $status) {
                return $q->where('status', $status);
            })
            ->latest()
            ->paginate(15);

        return response()->json($withdrawals);
    }

    //helper
    private function determineOwner(Request $request)
    {
        // Logique pour déterminer le propriétaire basé sur l'utilisateur connecté
        $user = $this->resolveUser();

        // Si c'est un admin qui agit pour quelqu'un d'autre
        if ($request->has('owner_type') && $request->has('owner_id')) {
            if (!$user->hasRole(['admin', 'manager'])) {
                abort(403, 'Non autorisé');
            }
            return $this->getOwnerById($request->owner_type, $request->owner_id);
        }

        // Sinon, retourner l'utilisateur connecté
        return $user;
    }

    private function getOwnerById(string $type, int $id)
    {
        return match ($type) {
            'user' => User::findOrFail($id),
            'company' => Company::findOrFail($id),
            'driver' => Pilote::findOrFail($id),
            default => abort(400, 'Type de propriétaire invalide')
        };
    }

    private function getOwnerName($owner): string
    {
        return match (get_class($owner)) {
            User::class => $owner->name,
            Company::class => $owner->name,
            Pilote::class => $owner->full_name,
            default => 'Inconnu'
        };
    }

    public function resolveUser()
    {
        return Auth::guard('sanctum')->user();
    }
}
