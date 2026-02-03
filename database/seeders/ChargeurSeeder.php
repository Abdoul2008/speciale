<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ChargeurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $chargeurs = [
        //     ['materiau' => 'Métal',
        //     'capacite' => '25',
        //     'etat' => 'Neuf',
        //     'date_aqui' => now(),
        //     'quant_chargeur' => '50',
        //     'calibre_id' => '1',
        //     'service_id' => '2',
        //     'observe_chargeur' => 'A réviser',
        //     'created_by' => '1'
        // ],
        //     ['materiau' => 'Hybride',
        //     'capacite' => '30',
        //     'etat' => 'Neuf',
        //     'date_aqui' => now(),
        //     'quant_chargeur' => '60',
        //     'calibre_id' => '2',
        //     'service_id' => '2',
        //     'observe_chargeur' => 'A réviser',
        //     'created_by' => '1'
        // ],
        //     ['materiau' => 'Polymère',
        //     'capacite' => '25',
        //     'etat' => 'USAGE',
        //     'date_aqui' => now(),
        //     'quant_chargeur' => '70',
        //     'calibre_id' => '3',
        //     'service_id' => '2',
        //     'observe_chargeur' => 'A réviser',
        //     'created_by' => '1'
        // ],
        // ];


        // foreach ($chargeurs as $chargeur) {
        //     DB::table('chargeurs')->insert([
        //         'materiau' => $chargeur['materiau'],
        //         'capacite' => $chargeur['capacite'],
        //         'etat' => $chargeur['etat'],
        //         'date_aqui' => $chargeur['date_aqui'],
        //         'quant_chargeur' => $chargeur['quant_chargeur'],
        //         'calibre_id' => $chargeur['calibre_id'],
        //         'service_id' => $chargeur['service_id'],
        //         'observe_chargeur' => $chargeur['observe_chargeur'],
        //         'created_by' => $chargeur['created_by'],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }
    }
}
