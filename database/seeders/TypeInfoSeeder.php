<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TypeInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $typeinfos = [
            'Ordinateur de bureau',
            'Ordinateur portable',
            'Unité centrale',
            'All-in-one (tout-en-un)',
            'Écran/moniteur',
            'Clavier',
            'Souris',
            'Imprimante',
            'Scanner',
            'Webcam',
            'Disque dur externe',
            'Clé USB',
            'NAS (serveur de stockage en réseau)',
            'SSD interne',
            'Routeur',
            'Switch',
            'Point d’accès Wi-Fi',
            'Modem',
            'Câble Ethernet',
            'Onduleur (UPS)',
            'Multiprise',
            'Station d’accueil',
            'Casque/micro',
            'Haut-parleurs',
            'Serveur (physique ou virtuel)',
            'Baie de serveur',
            'Firewall',
            'NAS/SAN',
            'Kit de nettoyage',
            'Testeur de câble réseau',
            'Logiciels systèmes (si tu veux inclure aussi)',
        ];
        foreach ($typeinfos as $typeinfo) {
            DB::table('type_infos')->insert([
                'nomtypeinfo' => $typeinfo,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
