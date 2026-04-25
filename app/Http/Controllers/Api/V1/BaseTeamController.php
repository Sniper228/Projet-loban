<?php
namespace App\Http\Controllers\Api\V1;


use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Request;

class BaseTeamController extends Controller
{
    protected function getCurrentUser()
    {
        return Auth::guard('api')->user();
    }

    protected function getCurrentCompanyId()
    {
        return app(PermissionRegistrar::class)->getPermissionsTeamId();
    }

    protected function checkCompanyPermission(string $permission): ?JsonResponse
    {
        /**
         * @var User $user
         */
        $user = $this->getCurrentUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $user->unsetRelation('roles')->unsetRelation('permissions');

        if (!$user->can($permission)) {
            return response()->json([
                'message' => 'Insufficient permissions',
                'permission' => $permission,
                'company_id' => $this->getCurrentCompanyId(),
                'user_permissions' => $user->getAllPermissions()->pluck('name'),
            ], 403);
        }

        return null;
    }

    protected function getUserCompanies()
    {
        /**
         * @var User $user
         */
        $user = $this->getCurrentUser();

        return $user->companies()->get();
    }
}
