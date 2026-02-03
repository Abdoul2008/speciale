<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PannePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les permissions pour la gestion des pannes
        $permissions = [
            'créer Panne',
            'show Panne',
            'modifier Panne',
            'supprimer Panne',
            // La permission 'créer Besoin' existe normalement déjà
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $this->command->info('Permissions pour les pannes créées avec succès!');

        // Attribuer les permissions aux rôles admin et super_admin
        $adminRole = Role::where('name', 'admin')->first();
        $superAdminRole = Role::where('name', 'super_admin')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
            $this->command->info('Permissions attribuées au rôle admin');
        }

        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($permissions);
            $this->command->info('Permissions attribuées au rôle super_admin');
        }
    }
}
