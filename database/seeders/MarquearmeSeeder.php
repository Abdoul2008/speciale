<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MarquearmeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $marquearmes = [
                ['nomMarquearme' => 'Glock', 'obsMarquearme' => 'Fabricant autrichien réputé pour ses pistolets semi-automatiques'],
                ['nomMarquearme' => 'Beretta', 'obsMarquearme' => 'Marque italienne connue pour ses armes de poing et ses fusils'],
                ['nomMarquearme' => 'Colt', 'obsMarquearme' => 'Fabricant américain célèbre pour ses revolvers et pistolets'],
                ['nomMarquearme' => 'FN Herstal', 'obsMarquearme' => 'Entreprise belge produisant des armes militaires et civiles'],
                ['nomMarquearme' => 'Heckler & Koch', 'obsMarquearme' => 'Marque allemande reconnue pour ses armes d’assaut et pistolets'],
                ['nomMarquearme' => 'Kalashnikov', 'obsMarquearme' => 'Célèbre constructeur russe connu pour le fusil AK-47'],
                ['nomMarquearme' => 'SIG Sauer', 'obsMarquearme' => 'Fabricant germano-suisse de pistolets et fusils'],
                ['nomMarquearme' => 'Smith & Wesson', 'obsMarquearme' => 'Marque américaine réputée pour ses revolvers'],
                ['nomMarquearme' => 'Taurus', 'obsMarquearme' => 'Marque brésilienne produisant des armes économiques'],
                ['nomMarquearme' => 'IWI', 'obsMarquearme' => 'Israeli Weapon Industries, célèbre pour le Tavor et l’Uzi'],
                ['nomMarquearme' => 'Remington', 'obsMarquearme' => 'Entreprise américaine spécialisée dans les fusils de chasse et de précision'],
            ];



        foreach ($marquearmes as $marquearme) {
            DB::table('marquearmes')->insert([
                'nomMarquearme' => $marquearme['nomMarquearme'],
                'obsMarquearme' => $marquearme['obsMarquearme'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
