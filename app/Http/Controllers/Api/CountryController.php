<?php
namespace App\Http\Controllers\Api;

use App\Models\Country;
use Orion\Http\Requests\Request;
use Orion\Http\Controllers\Controller;
use Orion\Concerns\DisableAuthorization;
use Illuminate\Database\Eloquent\Builder;

class CountryController extends Controller
{
    use DisableAuthorization;
    protected $model = Country::class;
    protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    {
        $query = parent::buildIndexFetchQuery($request, $requestedRelations);
        return $query->where('is_active', true);
    }
}
