<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorieMunitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorieMunitions = [
            ['nom_cat_munition' => 'C.P.A.P', 'obs_cat_munition' => 'RAS'],
            ['nom_cat_munition' => 'ARTIFICES', 'obs_cat_munition' => 'RAS'],
            ['nom_cat_munition' => 'ROQUETTES', 'obs_cat_munition' => 'RAS'],
            ['nom_cat_munition' => 'OBUS', 'obs_cat_munition' => 'RAS'],
            ['nom_cat_munition' => 'GROS CALIBRE', 'obs_cat_munition' => 'RAS'],
        ];

        foreach ($categorieMunitions as $categorie) {
            DB::table('categorie_munitions')->insert([
                'nom_cat_munition' => $categorie['nom_cat_munition'],
                'obs_cat_munition' => $categorie['obs_cat_munition'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
