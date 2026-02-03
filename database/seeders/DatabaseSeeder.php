<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            RoleSeeder::class,
            ServiceSeeder::class,
            AdminSeeder::class,
            PermissionSeeder::class,
            MarqueSeeder::class,
            ModeleSeeder::class,
            TypeSeeder::class,
            GradeSeeder::class,
            PermiSeeder::class,
            VehiculeSeeder::class,
            InitialeSeeder::class,
            TypeInfoSeeder::class,
            TypearmeSeeder::class,
            CategoriearmeSeeder::class,
            MarquearmeSeeder::class,
            CalibreSeeder::class,
            ArmeSeeder::class,
            ChargeurSeeder::class,
            MaterielspecifiqueSeeder::class,
            CategorieMunitionSeeder::class,
            CallibreCatSeeder::class,
        ]);
    }
}
