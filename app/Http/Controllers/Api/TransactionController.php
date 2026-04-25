<?php

namespace App\Http\Controllers\Api;

use App\Models\Transaction;
use Orion\Http\Requests\Request;
use App\Http\Traits\TraitResponse;
use App\Policies\TransactionPolicy;
use Illuminate\Support\Facades\Auth;
use Orion\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Resources\TransactionResource;

class TransactionController extends Controller
{
    use TraitResponse;
    public function __construct(
      //  private TransportService $transportService
    ) {
        parent::__construct();
    }
    /**
     * @var string
     */
    protected $model = Transaction::class;
   
    /**
     * @var string
     */
    protected $policy = TransactionPolicy::class;
    /**
     * @var string
     */
    protected $resource = TransactionResource::class;
    /**
     * Default pagination limit.
     */
    public function limit(): int
    {
        return 9999;
    }

    /**
     * Default pagination limit.
     */
    public function maxLimit(): int
    {
        return 9999;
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


    protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    {
        $query = parent::buildIndexFetchQuery($request, $requestedRelations);
            $user = $this->resolveUser();
        return $query->where('user_id', $user->id)->orderBy('created_at', 'desc');
    }
}
