<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CallibreCatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $callibreCats = [
            // Pour C.P.A.P (categorie_munition_id = 1)
            ['categorie_munition_id' => 1, 'calibre_cat' => '9*19 (PA)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '7,62*39 (AK)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '7,62*51 (T.E)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '7,62*54 (T.E)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '7,62*54 (PKM)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '12,7*108 (MIT)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '12,7*99 (M2)', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 1, 'calibre_cat' => '14,5*110 (KPVT)', 'obs_cat' => 'RAS'],

            // Pour ARTIFICES (categorie_munition_id = 2)
            ['categorie_munition_id' => 2, 'calibre_cat' => 'DEF', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 2, 'calibre_cat' => 'OF', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 2, 'calibre_cat' => 'FUMUGENES', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 2, 'calibre_cat' => 'ECLAIRANTE', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 2, 'calibre_cat' => 'ASSOURDISSANTE', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 2, 'calibre_cat' => 'AVEUGLANTE', 'obs_cat' => 'RAS'],

            // Pour ROQUETTES (categorie_munition_id = 3)
            ['categorie_munition_id' => 3, 'calibre_cat' => 'CHARGE CREUS', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 3, 'calibre_cat' => 'FRAGMENTATION', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 3, 'calibre_cat' => 'THERMOBARIQUE', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 3, 'calibre_cat' => 'TENDEME', 'obs_cat' => 'RAS'],

            // Pour OBUS (categorie_munition_id = 4)
            ['categorie_munition_id' => 4, 'calibre_cat' => '60 mm', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 4, 'calibre_cat' => '81 mm', 'obs_cat' => 'RAS'],
            ['categorie_munition_id' => 4, 'calibre_cat' => '120 mm', 'obs_cat' => 'RAS'],
        ];

        foreach ($callibreCats as $callibreCat) {
            DB::table('callibre_cats')->insert([
                'categorie_munition_id' => $callibreCat['categorie_munition_id'],
                'calibre_cat' => $callibreCat['calibre_cat'],
                'obs_cat' => $callibreCat['obs_cat'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
