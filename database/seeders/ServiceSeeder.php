<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                // Tableau des données à insérer
                $services = [
                    ['libelle' => 'Serv Informatique', 'nom' => 'Service Informatique'],
                    ['libelle' => 'Serv Transmission', 'nom' => 'Service Transmission'],
                    ['libelle' => 'Serv Armement', 'nom' => 'Service Armement'],
                    ['libelle' => 'Serv Automobile', 'nom' => 'Service Automobile'],
                    ['libelle' => 'Serv Casernement', 'nom' => 'Service Casernement'],
                    ['libelle' => 'Serv Trésorier', 'nom' => 'Service Trésorier'],
                    ['libelle' => 'Secretariat Usign', 'nom' => 'Service Sécrétariat Usign'],
                    ['libelle' => 'USIGN', 'nom' => 'Unite Speciale d\'Intervention de la Gendarmerie Nationale'],
                ];

                // Insertion des données dans la table `services`
                Service::insert($services);
    }
}
