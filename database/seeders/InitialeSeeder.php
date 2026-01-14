<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class InitialeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            DB::table('initiales')->insert([
            'nom_cdt'    => 'Capitaine KABORE',
            'nom_buro'   => 'Service Auto',
            'devise'     => 'La patrie ou la mort, nous vaincrons',
            'minist1'    => 'Ministere de la Defense',
            'minist2'    => 'et des anciens combattants',
            'corps'      => 'Gendarmerie Nationale',
            'legion'     => 'Unite Speciale d\'Intervention',
            'pays'       => 'Burkina Faso',
            'decoration' => 'Medaille de la Nation',
            'ville'      => 'Ouagadougou',
            'autre'      => 'Etat - Major',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
