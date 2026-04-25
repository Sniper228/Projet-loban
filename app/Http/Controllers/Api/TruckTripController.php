<?php

namespace App\Http\Controllers\Api;

use App\Http\Traits\TraitResponse;
use App\Models\Transport;
use App\Events\TripStatusEvent;
use Orion\Http\Requests\Request;
use App\Jobs\ProcessOrderPending;
use App\Policies\TransportPolicy;
use Illuminate\Support\Facades\Auth;
use Orion\Http\Controllers\Controller;
use App\Http\Requests\TransportRequest;
use App\Http\Resources\TransportResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

class TruckTripController extends Controller
{

    use TraitResponse;
    public function __construct(
    ) {
        parent::__construct();
    }
    /**
     * @var string
     */
    protected $model = Transport::class;
    /**
     * @var string
     */
    protected $request = TransportRequest::class;
    /**
     * @var string
     */
    protected $policy = TransportPolicy::class;
    /**
     * @var string
     */
    protected $resource = TransportResource::class;
    /**
     * Default pagination limit.
     */
    public function limit(): int
    {
        return 999;
    }

    public function maxLimit(): int
    {
        return 999;
    }

    /**
     * @param  Transport  $transport
     */
    protected function beforeStore(Request $request, $transport)
    {
        /**
         * @var User $user
         */
        $user = $this->resolveUser();
        $amount = $request->total_price;
        $transport->customer_id = $user->id;
        if (Transport::where('customer_id', $user->id)->whereIn('status', ['pending', 'accepted', 'in progress'])->exists()) {
            throw new HttpResponseException(response()->json([
                'message' => 'Vous avez déjà une course en cours.',
            ], 409));
        }
        if ($amount <= 0) {
            throw new HttpResponseException(response()->json([
                'message' => 'Montant de la course invalide.',
            ], 409));
        }

        if ($request->payment_method === 'online') {
            $user->createWalletIfNotExists();
            if ($user->getWalletBalance() < $amount) {
                throw new HttpResponseException(response()->json([
                    'message' => 'Solde insuffisant.',
                ], 403));
            }
            $transport->payment_status = 'processing';
        }
        if ($request->payment_method === 'cash_on_delivery') {

            $transport->payment_status = 'processing';
        }
    }

    /**
     * Runs.
     *
     * @param Request $request
     * @param Transport $transport
     */
    protected function afterStore(Request $request, $transport)
    {
        if ($request->hasFile('proof')) {
            $transport->addMediaFromRequest('proof')
                ->toMediaCollection('proof');
        }
        ProcessOrderPending::dispatch((string) $transport->id);
    }

    protected function afterUpdate(Request $request, $transport)
    {
        broadcast(new TripStatusEvent($transport));
    }

    protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    {
        $query = parent::buildIndexFetchQuery($request, $requestedRelations);
        return $query->orderBy('created_at', 'desc');
    }


    public function exposedScopes(): array
    {
        return ['asCustomer', 'asPilote'];
    }


    public function filterableBy(): array
    {
        return ['id', 'title', 'company.id', 'created_at', 'status'];
    }


    public function searchableBy(): array
    {
        return ['title', 'departure_address', 'arrival_address', 'pilote.full_name', 'company.name', 'status'];
    }


    public function sortableBy(): array
    {
        return ['id', 'created_at', 'updated_at'];
    }


    public function includes(): array
    {
        return ['pilote', 'vehicleType', 'pilote.vehicle.vehicleType', 'company', 'customer', 'pilote.currentVehicle.vehicleType'];
    }


    public function alwaysIncludes(): array
    {
        return ['pilote', 'vehicleType', 'pilote.vehicle.vehicleType', 'company', 'customer', 'pilote.currentVehicle.vehicleType'];
    }

    /**
     * Retrieves currently authenticated user based on the guard.
     *
     * @return \Illuminate\Contracts\Auth\Authenticatable|User
     */
    public function resolveUser()
    {
        return Auth::guard('sanctum')->user();
    }

    public function accept(Transport $transport): JsonResponse
    {
        $transport->update(['pilote_id' => $this->resolveUser()->pilote->id]);
        if ($transport->status !== 'pending') {
            throw new HttpResponseException(response()->json([
                'message' => "Impossible d'accepter une course déjà en cours'.",
            ], 400));
        }
        return $this->ResponseSuccess('Transport accepté', new TransportResource($transport->load('pilote', 'vehicleType', 'company', 'customer')));
    }

    public function start(Transport $transport): JsonResponse
    {
        return $this->ResponseSuccess('Livraison démarrée', new TransportResource($transport->load('pilote', 'vehicleType', 'company', 'customer')));
    }

    public function complete(Request $request, Transport $transport): JsonResponse
    {
        //     if (!$this->validateCompletionCode($transport, $data['code'])) {
        //         throw new HttpResponseException(response()->json([
        //             'message' => 'code de verification invalide.',
        //         ], 400));
        //     }
        //     $transport->update(['status' => 'completed']);
        //     $transport->update(['completed_at' => now()]);
        return $this->ResponseSuccess('Transport terminé', new TransportResource($transport->load('pilote', 'vehicleType', 'company', 'customer')));
    }

    public function cancel(Transport $transport): JsonResponse
    {
        return $this->ResponseSuccess('Transport annulé', new TransportResource($transport->load('pilote', 'vehicleType', 'company', 'customer')));
    }
}
