<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SyncPermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:permissions:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchroniser les permissions et créer un super admin si nécessaire';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Génération des permissions en cours...');

         $adminRole = Role::firstOrCreate(['name' => 'super admin', 'guard_name' => 'web']);
        // $adminRole->syncPermissions(Permission::all()->pluck('name'));

        $this->info('🎉 Permissions générées avec succès !');

        $superAdmin = User::where('email', 'najahscore@gmail.com')->first();

        if (! $superAdmin) {
            $superAdmin = User::create([
                'name' => 'Najah\'s Core',
                'email' => 'najahscore@gmail.com',
                'phone' => '+22898754525',
                'iso_code' => 'TG',
                'password' => Hash::make('?0Ant1Work'),
            ]);

            $superAdmin->assignRole($adminRole);
            $this->info('🛠️ Super Admin créé avec succès.');
        } else {
            $this->info('✅ Super Admin existe déjà.');
        }
    }
}
