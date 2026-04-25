<?php
namespace App\Http\Services;


use App\Models\Role;
use App\Models\User;
use App\Models\Company;
use App\Constants\Roles;
use Spatie\Permission\PermissionRegistrar;

class RoleService
{
    /**
     * Assigne le rôle OWNER à un utilisateur pour un company
     */
    public function assignAdminRole(Company $company, User $user): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

        $role = Role::firstOrCreate(
            ['name' => Roles::ADMIN, 'company_id' => $company->id],
            ['guard_name' => 'api']
        );

        $permissions = Roles::ROLE_PERMISSIONS[Roles::ADMIN] ?? [];
        if (!empty($permissions) && $role->permissions->isEmpty()) {
            $role->syncPermissions($permissions);
        }

        if (!$user->hasRole($role)) {
            $user->assignRole($role);
        }
    }

    /**
     * Assigne un rôle spécifique à un utilisateur pour un company
     */
    public function assignRole(Company $company, User $user, string $roleName): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

        $role = Role::firstOrCreate(
            ['name' => $roleName, 'company_id' => $company->id],
            ['guard_name' => 'api']
        );

        $permissions = Roles::ROLE_PERMISSIONS[$roleName] ?? [];
        if (!empty($permissions) && $role->permissions->isEmpty()) {
            $role->syncPermissions($permissions);
        }

        if (!$user->hasRole($role)) {
            $user->assignRole($role);
        }
    }

    /**
     * Retire un rôle d'un utilisateur pour un company
     */
    public function removeRole(Company $company, User $user, string $roleName): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

        $role = Role::where('name', $roleName)
            ->where('company_id', $company->id)
            ->first();

        if ($role && $user->hasRole($role)) {
            $user->removeRole($role);
        }
    }

    /**
     * Vérifie si un utilisateur a un rôle spécifique dans un company
     *
     */
    public function userHasRole(Company $company, User $user, string $roleName): bool
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

        return $user->hasRole($roleName);
    }

    /**
     * Nettoie le contexte des permissions
     */
    public function clearPermissionContext(): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);
    }
}
