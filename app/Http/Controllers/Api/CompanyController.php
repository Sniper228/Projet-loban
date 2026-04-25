<?php

namespace App\Http\Controllers\Api;

use App\Models\Company;
use Orion\Http\Requests\Request;

use Illuminate\Support\Facades\Auth;
use Orion\Concerns\DisableAuthorization;
use Orion\Http\Controllers\Controller;

class CompanyController extends Controller
{
    use DisableAuthorization;
    /**
     * Fully-qualified model class name
     */
    protected $model = Company::class; // or "App\Models\Company"
    /**
     * Default pagination limit.
     *
     * @return int
     */
    public function limit(): int
    {
        return 20;
    }
    public function maxLimit(): int
    {
        return 999;
    }

    /**
     * Retrieves currently authenticated user based on the guard.
     *
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function resolveUser()
    {
        return Auth::guard('sanctum')->user();
    }
}
