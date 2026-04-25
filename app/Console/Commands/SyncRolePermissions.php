<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\Company;
use App\Models\Permission;
use App\Constants\Roles;
use Illuminate\Console\Command;
use Spatie\Permission\PermissionRegistrar;

class SyncRolePermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-role-permissions
                            {--role=admin : Le nom du rôle à synchroniser}
                            {--company= : ID d\'une compagnie spécifique (optionnel)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchroniser les permissions des rôles pour toutes les compagnies (ou une compagnie spécifique)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $roleName = $this->option('role');
        $companyId = $this->option('company');

        // Vérifier que le rôle existe dans les constantes
        if (!isset(Roles::ROLE_PERMISSIONS[$roleName])) {
            $this->error("❌ Le rôle '{$roleName}' n'existe pas dans les constantes.");
            $this->info("Rôles disponibles : " . implode(', ', array_keys(Roles::ROLE_PERMISSIONS)));
            return 1;
        }

        $this->info("🔄 Synchronisation des permissions du rôle '{$roleName}' en cours...");
        $this->newLine();

        // Récupérer les permissions à synchroniser
        $permissionsToSync = Roles::ROLE_PERMISSIONS[$roleName] ?? [];

        if (empty($permissionsToSync)) {
            $this->warn(" Aucune permission définie pour le rôle '{$roleName}'.");
            return 0;
        }

        // S'assurer que toutes les permissions existent dans la table permissions
        $this->info("Vérification des permissions...");
        foreach ($permissionsToSync as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }
        $this->info("" . count($permissionsToSync) . " permissions vérifiées");
        $this->newLine();

        // Récupérer les compagnies à traiter
        if ($companyId) {
            $company = Company::find($companyId);
            if (!$company) {
                $this->error("Compagnie avec l'ID '{$companyId}' non trouvée.");
                return 1;
            }
            $companies = collect([$company]);
        } else {
            $companies = Company::all();
        }

        if ($companies->isEmpty()) {
            $this->warn("Aucune compagnie trouvée.");
            return 0;
        }

        $this->info("Traitement de " . $companies->count() . " compagnie(s)...");
        $this->newLine();

        $successCount = 0;
        $errorCount = 0;
        $skippedCount = 0;

        $progressBar = $this->output->createProgressBar($companies->count());
        $progressBar->start();

        // foreach ($companies as $company) {
        //     try {
        //         // Définir le contexte multi-tenant
        //         app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

        //         // Récupérer ou créer le rôle pour cette compagnie
        //         $role = Role::firstOrCreate(
        //             ['name' => $roleName, 'company_id' => $company->id],
        //             ['guard_name' => 'web']
        //         );

        //         // Compter les permissions avant
        //         $permissionsBefore = $role->permissions->count();

        //         // Synchroniser les permissions (remplace toutes les permissions existantes)
        //         $role->syncPermissions($permissionsToSync);

        //         // Compter les permissions après
        //         $permissionsAfter = $role->permissions->count();

        //         if ($permissionsBefore === $permissionsAfter && $permissionsAfter === count($permissionsToSync)) {
        //             $skippedCount++;
        //         } else {
        //             $successCount++;
        //             $this->newLine();
        //             $this->line(" {$company->name}: {$permissionsBefore} → {$permissionsAfter} permissions");
        //         }

        //         // Nettoyer le contexte
        //         app(PermissionRegistrar::class)->setPermissionsTeamId(null);

        //     } catch (\Exception $e) {
        //         $errorCount++;
        //         $this->newLine();
        //         $this->error(" {$company->name}: " . $e->getMessage());
        //         app(PermissionRegistrar::class)->setPermissionsTeamId(null);
        //     }

        //     $progressBar->advance();
        // }
        foreach ($companies as $company) {
            try {
                app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

                foreach (['web', 'api'] as $guard) {

                    $role = Role::firstOrCreate(
                        [
                            'name' => $roleName,
                            'company_id' => $company->id,
                            'guard_name' => $guard,
                        ]
                    );

                    $before = $role->permissions()->count();

                    $permissions = Permission::whereIn('name', $permissionsToSync)
                        ->where('guard_name', $guard)
                        ->get();

                    $role->syncPermissions($permissions);

                    $after = $role->permissions()->count();

                    if ($before === $after && $after === $permissions->count()) {
                        $skippedCount++;
                    } else {
                        $successCount++;
                        $this->line(" {$company->name} [$guard]: {$before} → {$after}");
                    }
                }

            } catch (\Throwable $e) {
                $errorCount++;
                $this->error(" {$company->name}: {$e->getMessage()}");
            } finally {
                app(PermissionRegistrar::class)->setPermissionsTeamId(null);
                $progressBar->advance();
            }
        }

        $progressBar->finish();
        $this->newLine(2);

        // Afficher le résumé
        $this->info('Résumé de la synchronisation :');
        $this->table(
            ['Statut', 'Nombre'],
            [
                ['Synchronisées', $successCount],
                ['Déjà à jour', $skippedCount],
                ['Erreurs', $errorCount],
                ['Total', $companies->count()],
            ]
        );

        if ($errorCount === 0) {
            $this->info('Synchronisation terminée avec succès !');
            return 0;
        } else {
            $this->warn("Synchronisation terminée avec {$errorCount} erreur(s).");
            return 1;
        }
    }
}
