<?php

namespace App\Models\Scopes;

use App\Helpers\TenantResolver;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Spatie\Permission\PermissionRegistrar;

class EntrepriseScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (!method_exists($model, 'company')) {
            return;
        }

        $user = auth('api')->user();
        if (!$user) {
            return;
        }

        if ($user->roles()->whereNull('roles.company_id')->exists()) {
            app(PermissionRegistrar::class)->setPermissionsTeamId(null);

            return;
        }

        $tenant = TenantResolver::resolve(auth('api')->user());

        if (!$tenant) {
            abort(403);
        }

        app(PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);

        $builder->where(
            $model->getTable() . '.company_id',
            $tenant->id
        );
    }

}
