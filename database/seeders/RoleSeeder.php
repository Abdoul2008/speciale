<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'utilisateur']);
        Role::create(['name' => 'Admin_Metier']);
        Role::create(['name' => 'Manager']);
        Role::create(['name' => 'Admin_parc_auto']);
        Role::create(['name' => 'Admin_parc_armement']);
        Role::create(['name' => 'Admin casernement']);
        Role::create(['name' => 'Admin_parc_informatique']);
        Role::create(['name' => 'Admin_parc_transmission']);
        Role::create(['name' => 'commandant d\'unité']);
        Role::create(['name' => 'Trésorié']);
        Role::create(['name' => 'Chef de Mission']);
    }
}
