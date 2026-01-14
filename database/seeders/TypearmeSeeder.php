<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TypearmeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $typearmes = [
            ['nomTypearme' => 'Pistolet automatique', 'libelleTypearme' => 'Arme de poing à tir rapide utilisée par les forces de sécurité'],
            ['nomTypearme' => 'Revolver', 'libelleTypearme' => 'Arme de poing à barillet, simple et robuste'],
            ['nomTypearme' => 'Fusil d’assaut', 'libelleTypearme' => 'Arme d’épaule semi-automatique ou automatique utilisée en combat'],
            ['nomTypearme' => 'Fusil de chasse', 'libelleTypearme' => 'Arme à canon long destinée à la chasse'],
            ['nomTypearme' => 'Mitraillette', 'libelleTypearme' => 'Petite arme automatique utilisée à courte distance'],
            ['nomTypearme' => 'Carabine', 'libelleTypearme' => 'Arme longue légère, souvent utilisée pour le tir de précision'],
            ['nomTypearme' => 'Fusil de précision', 'libelleTypearme' => 'Arme à lunette pour le tir à longue distance'],
            ['nomTypearme' => 'Lance-roquettes', 'libelleTypearme' => 'Arme lourde portable utilisée pour lancer des projectiles explosifs'],
            ['nomTypearme' => 'Grenade', 'libelleTypearme' => 'Explosif portatif utilisé dans les combats rapprochés'],
            ['nomTypearme' => 'Arme artisanale', 'libelleTypearme' => 'Arme fabriquée de manière non conventionnelle'],
            ['nomTypearme' => 'Arme blanche', 'libelleTypearme' => 'Arme tranchante ou perforante comme couteau ou machette'],
        ];

        
        
        

        foreach ($typearmes as $typearme) {
            DB::table('typearmes')->insert([
                'nomTypearme' => $typearme['nomTypearme'],
                'libelleTypearme' => $typearme['libelleTypearme'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
