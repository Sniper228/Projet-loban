<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pilote;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Services\WalletService;

class WithdrawalRequestController extends Controller
{
    public function __construct(private WalletService $walletService)
    {
        //  $this->middleware(['auth', 'role:admin,manager']);
    }
    protected $model = WithdrawalRequest::class;
    public function index(Request $request)
    {
        $query = WithdrawalRequest::with(['wallet.ownerable', 'approver'])
            ->when($request->status, function ($q, $status) {
                return $q->where('status', $status);
            })
            ->when($request->owner_type, function ($q, $type) {
                $modelClass = match ($type) {
                    'user' => User::class,
                    'company' => Company::class,
                    'driver' => Pilote::class,
                    default => null
                };
                return $modelClass ? $q->where('owner_type', $modelClass) : $q;
            })
            ->when($request->min_amount, function ($q, $amount) {
                return $q->where('amount', '>=', $amount);
            })
            ->when($request->max_amount, function ($q, $amount) {
                return $q->where('amount', '<=', $amount);
            });

        $withdrawals = $query->latest()->paginate(20);

        return response()->json($withdrawals);
    }

    // public function show(WithdrawalRequest $withdrawal)
    // {
    //     $withdrawal->load(['wallet.ownerable', 'approver']);
    //     return response()->json($withdrawal);
    // }

    // public function approve(Request $request, WithdrawalRequest $withdrawal)
    // {
    //     $request->validate([
    //         'admin_comments' => 'nullable|string|max:500'
    //     ]);

    //     try {
    //         if ($request->admin_comments) {
    //             $withdrawal->update(['admin_comments' => $request->admin_comments]);
    //         }

    //         $approvedWithdrawal = $this->walletService->approveWithdrawal(
    //             $withdrawal,
    //             auth()->user()
    //         );

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Demande de retrait approuvée avec succès',
    //             'withdrawal' => $approvedWithdrawal
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 400);
    //     }
    // }

    // public function reject(Request $request, WithdrawalRequest $withdrawal)
    // {
    //     // $request->validate([
    //     //     'reason' => 'required|string|max:500'
    //     // ]);

    //     if (!$withdrawal->canBeRejected()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Cette demande ne peut plus être rejetée'
    //         ], 400);
    //     }

    //     try {
    //         DB::transaction(function () use ($withdrawal, $request) {
    //             $wallet = $withdrawal->wallet()->lockForUpdate()->first();

    //             // Libérer le montant bloqué
    //             $wallet->pending_balance -= $withdrawal->amount;
    //             $wallet->save();

    //             // Marquer comme rejeté
    //             $withdrawal->update([
    //                 'status' => 'rejected',
    //                 'admin_comments' => $request->reason,
    //                 'approved_by' => auth()->id(),
    //                 'approved_at' => now()
    //             ]);

    //             // Logger la transaction d'annulation
    //             WalletTransaction::create([
    //                 'wallet_id' => $wallet->id,
    //                 'type' => 'withdrawal',
    //                 'amount' => 0, // Pas de mouvement d'argent
    //                 'balance_before' => $wallet->balance,
    //                 'balance_after' => $wallet->balance,
    //                 'description' => 'Retrait rejeté #' . $withdrawal->id,
    //                 'metadata' => [
    //                     'withdrawal_id' => $withdrawal->id,
    //                     'reason' => $request->reason,
    //                     'action' => 'rejected'
    //                 ],
    //                 'status' => 'completed',
    //                 'processed_by' => auth()->id()
    //             ]);
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Demande de retrait rejetée'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // Statistiques pour dashboard admin
    // public function stats()
    // {
    //     $stats = [
    //         'pending_count' => WithdrawalRequest::pending()->count(),
    //         'pending_amount' => WithdrawalRequest::pending()->sum('amount'),
    //         'today_completed' => WithdrawalRequest::whereDate('completed_at', today())
    //             ->where('status', 'completed')->count(),
    //         'today_amount' => WithdrawalRequest::whereDate('completed_at', today())
    //             ->where('status', 'completed')->sum('amount'),
    //         'by_owner_type' => WithdrawalRequest::pending()
    //             ->selectRaw('owner_type, COUNT(*) as count, SUM(amount) as total_amount')
    //             ->groupBy('owner_type')
    //             ->get()
    //             ->map(function ($item) {
    //                 $type_name = match ($item->owner_type) {
    //                     User::class => 'Utilisateurs',
    //                     Company::class => 'Compagnies',
    //                     Pilote::class => 'Pilotes',
    //                     default => 'Autres'
    //                 };
    //                 return [
    //                     'type' => $type_name,
    //                     'count' => $item->count,
    //                     'amount' => $item->total_amount
    //                 ];
    //             })
    //     ];

    //     return response()->json($stats);
    // }
}
