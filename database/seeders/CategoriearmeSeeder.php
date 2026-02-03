<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategoriearmeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriearmes = [
            ['nomCategorie' => 'Armes Petit Calibre', 'libelleCategorie' => 'Armes qui à un petit calibrage'],
            ['nomCategorie' => 'Armes Gros Calibre', 'libelleCategorie' => 'Armes qui à un petit calibrage'],
            // ['nomCategorie' => 'Armes automatiques', 'libelleCategorie' => 'Armes capables de tirer en rafale, comme les mitraillettes et fusils d’assaut'],
            // ['nomCategorie' => 'Armes semi-automatiques', 'libelleCategorie' => 'Tirent un coup par pression sur la détente, rechargement automatique'],
            // ['nomCategorie' => 'Armes blanches', 'libelleCategorie' => 'Armes tranchantes ou contondantes comme couteaux, machettes, sabres'],
            // ['nomCategorie' => 'Armes de guerre', 'libelleCategorie' => 'Armes réservées à l’usage militaire telles que lance-roquettes, mitrailleuses lourdes'],
            // ['nomCategorie' => 'Armes artisanales', 'libelleCategorie' => 'Armes fabriquées de manière non industrielle, souvent sans contrôle'],
            // ['nomCategorie' => 'Armes à feu d’épaule', 'libelleCategorie' => 'Catégorie englobant fusils de chasse, carabines et autres armes longues'],
            // ['nomCategorie' => 'Armes non létales', 'libelleCategorie' => 'Armes conçues pour neutraliser sans tuer (ex: tasers, flashballs)'],
            // ['nomCategorie' => 'Explosifs', 'libelleCategorie' => 'Dispositifs explosifs comme les grenades ou mines'],
        ];



        foreach ($categoriearmes as $categoriearme) {
            DB::table('categories')->insert([
                'nomCategorie' => $categoriearme['nomCategorie'],
                'libelleCategorie' => $categoriearme['libelleCategorie'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
