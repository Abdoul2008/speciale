<?php

namespace Database\Seeders;

use App\Models\Arme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArmeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Arme::create([
        //     'service_id'      => 1,
        //     'numero_serie'    => 'ARME-001-2025',
        //     'categorie_id'    => 2,
        //     'marquearme_id'   => 3,
        //     'typearme_id'     => 4,
        //     'calibre_id'      => 1,
        //     'etat'            => 'Bon',
        //     'couleur'         => 'Noir',
        //     'provenance'      => 'Stock Central',
        //     'date_creation'   => now(),
        //     'observation'     => 'Aucune observation',
        //     'created_by'      => 1,
        // ]);

        // // Tu peux en ajouter plusieurs :
        // Arme::create([
        //     'service_id'      => 2,
        //     'numero_serie'    => 'ARME-002-2025',
        //     'categorie_id'    => 2,
        //     'marquearme_id'   => 4,
        //     'typearme_id'     => 5,
        //     'calibre_id'      => 2,
        //     'etat'            => 'Moyen',
        //     'couleur'         => 'Camouflage',
        //     'provenance'      => 'Don',
        //     'date_creation'   => now(),
        //     'observation'     => 'A réviser',
        //     'created_by'      => 1,
        // ]);

        // // Tu peux en ajouter plusieurs :
        // Arme::create([
        //     'service_id'      => 2,
        //     'numero_serie'    => 'ARME-003-2025',
        //     'categorie_id'    => 3,
        //     'marquearme_id'   => 5,
        //     'typearme_id'     => 1,
        //     'calibre_id'      => 3,
        //     'etat'            => 'Bon',
        //     'couleur'         => 'Camouflage',
        //     'provenance'      => 'CED',
        //     'date_creation'   => now(),
        //     'observation'     => 'A réviser',
        //     'created_by'      => 1,
        // ]);


    }
}
