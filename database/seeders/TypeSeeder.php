<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['nomT' => 'Voiture de sport', 'obsT' => 'Véhicule rapide avec un design orienté vers la performance'],
            ['nomT' => 'Voiture citadine', 'obsT' => 'Véhicule compact conçu pour la conduite en ville'],
            ['nomT' => 'Véhicule utilitaire', 'obsT' => 'Véhicule destiné à transporter des biens ou du matériel'],
            ['nomT' => 'Voiture tout-terrain', 'obsT' => 'Véhicule conçu pour rouler sur des terrains difficiles'],
            ['nomT' => 'Véhicule électrique', 'obsT' => 'Véhicule fonctionnant entièrement avec de l’électricité'],
        ];




        foreach ($types as $type) {
            DB::table('types')->insert([
                'nomT' => $type['nomT'],
                'obsT' => $type['obsT'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
