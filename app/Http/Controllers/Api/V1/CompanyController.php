<?php

namespace App\Http\Controllers\Api\V1;

use App\JsonApi\V1\Companies\CompanyQuery;
use App\JsonApi\V1\Companies\CompanySchema;
use App\Models\Company;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use LaravelJsonApi\Core\Document\Error;
use LaravelJsonApi\Core\Responses\DataResponse;
use LaravelJsonApi\Core\Responses\ErrorResponse;
use LaravelJsonApi\Core\Responses\MetaResponse;
use LaravelJsonApi\Laravel\Http\Controllers\Actions;

class CompanyController extends BaseTeamController
{

    use Actions\FetchMany;
    use Actions\FetchOne;
    use Actions\Store;
    use Actions\Update;
    use Actions\Destroy;
    use Actions\FetchRelated;
    use Actions\FetchRelationship;
    use Actions\UpdateRelationship;
    use Actions\AttachRelationship;
    use Actions\DetachRelationship;
    public function teamView()
    {
        try {
            $teams = $this->getUserCompanies();
            return DataResponse::make($teams);
        } catch (\Throwable $th) {
            return ErrorResponse::make(
                Error::make()
                    ->setStatus(500)
                    ->setDetail('server error.')
            );
        }
    }

    public function switch(Request $request)
    {

        try {
            $validated = $request->validate([
                'company_id' => 'required|exists:companies,id',
            ]);

            /** @var User $user */
            $user = $this->getCurrentUser();
            $medicalCenterId = $validated['company_id'];

            if (!$user->isInTenant($medicalCenterId)) {
                return ErrorResponse::make(
                    Error::make()
                        ->setStatus(403)
                        ->setDetail('You do not belong to this company.')
                );

            }

            setPermissionsTeamId($medicalCenterId);

            $user->unsetRelation('roles')
                ->unsetRelation('permissions');

            return MetaResponse::make([
                'message' => 'Tenant switched successfully.',
                'company_id' => $medicalCenterId,
                'permissions' => $user->getAllPermissions()->pluck('name'),
            ]);

        } catch (\Throwable $th) {
            return ErrorResponse::make(
                Error::make()
                    ->setStatus(500)
                    ->setDetail('server error.' . $th)
            );
        }
    }

    public function companyKpiCard(
        CompanySchema $schema,
        CompanyQuery $query,
        Company $company
    ) {

        Gate::authorize('view-any company', $company);
        // Transports
        $totalTransports = $company->transports()->count();
        $activeTransports = $company->transports()->where('status', 'active')->count();
        $completedTransports = $company->transports()->where('status', 'completed')->count();
        $cancelledTransports = $company->transports()->where('status', 'canceled')->count();

        $completionRate = $totalTransports > 0
            ? round(($completedTransports / $totalTransports) * 100, 2)
            : 0;

        //   Truck trips
        $totalTrips = $company->truckTrips()->count();
        $plannedTrips = $company->truckTrips()->where('status', 'planned')->count();
        $ongoingTrips = $company->truckTrips()->where('status', 'in progress')->count();
        $finishedTrips = $company->truckTrips()->where('status', 'finished')->count();
        $cancelledTrips = $company->truckTrips()->where('status', 'canceled')->count();

        // Finance
        $totalRevenue = WalletTransaction::query()
            ->whereHas('wallet', function ($q) use ($company) {
                $q->where('ownerable_type', Company::class)
                    ->where('ownerable_id', $company->id);
            })
            ->where('type', 'payment_received')
            ->where('status', 'completed')
            ->sum('amount');
        $totalTransactions = WalletTransaction::query()
            ->whereHas('wallet', function ($q) use ($company) {
                $q->where('ownerable_type', Company::class)
                    ->where('ownerable_id', $company->id);
            })
            ->where('status', 'completed')
            ->count();
        $totalWithdrawals = WalletTransaction::query()
            ->whereHas('wallet', function ($q) use ($company) {
                $q->where('ownerable_type', Company::class)
                    ->where('ownerable_id', $company->id);
            })
            ->where('type', 'withdrawal')
            ->where('status', 'completed')
            ->sum('amount');
        $totalCommission = WalletTransaction::query()
            ->whereHas('wallet', function ($q) use ($company) {
                $q->where('ownerable_type', Company::class)
                    ->where('ownerable_id', $company->id);
            })
            ->where('type', 'commission')
            ->where('status', 'completed')
            ->sum('amount');
        $totalWithdrawals = WalletTransaction::query()
            ->whereHas('wallet', function ($q) use ($company) {
                $q->where('ownerable_type', Company::class)
                    ->where('ownerable_id', $company->id);
            })
            ->where('type', 'withdrawal')
            ->where('status', 'completed')
            ->sum('amount');
        $walletBalance = optional($company->wallet)->balance ?? 0;

        // // Resources
        $vehiclesCount = $company->vehicles()->count();
        $activeDriversCount = $company->activeDrivers()->count();
        $membersCount = $company->members()->count();

        // KPI final
        $kpis = [
            'transports' => [
                'total' => $totalTransports,
                'active' => $activeTransports,
                'completed' => $completedTransports,
                'cancelled' => $cancelledTransports,
                'completion_rate' => $completionRate,
            ],
            'truck_trips' => [
                'total' => $totalTrips,
                'planned' => $plannedTrips,
                'ongoing' => $ongoingTrips,
                'finished' => $finishedTrips,
                'cancelled' => $cancelledTrips,
            ],
            'financials' => [
                'total_revenue' => $totalRevenue,
                'total_withdrawals' => $totalWithdrawals,
                'wallet_balance' => $company->wallet?->balance ?? 0,
                'currency' => 'XOF',
            ],
            'resources' => [
                'vehicles' => $vehiclesCount,
                'active_drivers' => $activeDriversCount,
                'members' => $membersCount,
            ],
            'alerts' => [
                'wallet_below_threshold' =>
                    $walletBalance < ($company->wallet_warning_threshold ?? 0),
                'cash_payment_blocked' => (bool) $company->cash_payment_blocked,
            ],
            'generated_at' => now()->toIso8601String(),
        ];

        return response()->json([
            'jsonapi' => [
                'version' => '1.0',
            ],
            'data' => [
                'type' => 'company-transport-kpi',
                'id' => $company->id,
                'attributes' => $kpis,
            ],
        ], 200);
    }
}
