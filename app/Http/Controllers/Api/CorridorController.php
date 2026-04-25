<?php
namespace App\Http\Controllers\Api;

use App\Models\Corridor;
use Orion\Http\Requests\Request;
use Orion\Http\Controllers\Controller;
use Orion\Concerns\DisableAuthorization;
use Illuminate\Database\Eloquent\Builder;

class CorridorController extends Controller
{
    use DisableAuthorization;
    protected $model = Corridor::class;
    // protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    // {
    //     $query = parent::buildIndexFetchQuery($request, $requestedRelations);
    //     return $query->where('is_active', true);
    // }

    
    public function exposedScopes(): array
    {
        return ['inCountry', 'international'];
    }

}
