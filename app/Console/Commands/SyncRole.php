<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Constants\Roles;
use App\Models\Permission;
use Illuminate\Console\Command;

class SyncRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:roles:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer et synchroniser les rôles de l\'application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Création des rôles en cours...');

        $rolesToCreate = array_filter(Roles::ALL_ROLES, function ($role) {
            return $role !== Roles::ADMIN;
        });
        foreach ($rolesToCreate as $roleName) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
            ]);

            $this->info("✅ Rôle créé : {$roleName}");

            if ($roleName === Roles::SUPER_ADMIN) {
                $allPermissions = Permission::all()->pluck('name')->toArray();
                $role->syncPermissions($allPermissions);
                $this->info("🔐 Toutes les permissions assignées au SUPER_ADMIN (" . count($allPermissions) . " permissions)");
            } elseif (isset(Roles::ROLE_PERMISSIONS[$roleName])) {
                $permissions = Roles::ROLE_PERMISSIONS[$roleName];
                foreach ($permissions as $permissionName) {
                    Permission::firstOrCreate(['name' => $permissionName]);
                }
                $role->syncPermissions($permissions);
                $this->info("🔐 Permissions synchronisées pour le rôle : {$roleName} (" . count($permissions) . " permissions)");
            }
        }
        $this->info('🎉 Tous les rôles et permissions ont été créés avec succès !');
    }
}
