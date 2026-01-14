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
                    ['libelle' => 'Cab.', 'nom' => 'Cabinet'],
                    ['libelle' => 'DOE', 'nom' => 'Direction Organisation et Emploi'],
                    ['libelle' => 'DCRTI', 'nom' => 'Direction du Centre de Recherche et de Traitement de l’Information'],
                    ['libelle' => 'DIMGN', 'nom' => 'Direction de l’Intendance Militaire de la Gendarmerie Nationale'],
                    ['libelle' => 'DRHGN', 'nom' => 'Direction des Ressources Humaines de la Gendarmerie Nationale'],
                    ['libelle' => 'DPJGN', 'nom' => 'Direction de la Police Judiciaire de la Gendarmerie Nationale'],
                    ['libelle' => 'DLG', 'nom' => 'Direction de la Logistique Gendarmerie'],
                    ['libelle' => 'DT', 'nom' => 'Direction des Transmissions'],
                    ['libelle' => 'DSIGN', 'nom' => 'Direction des services informatiques de la Gendarmerie Nationale'],
                    ['libelle' => 'DSSGN', 'nom' => 'Direction des Services de Santé de la Gendarmerie Nationale'],
                    ['libelle' => 'DCRPGN', 'nom' => 'Direction de la communication et des relations publiques de la Gendarmerie Nationale'],
                    ['libelle' => 'USIGN', 'nom' => 'Unite Speciale d\'Intervention de la Gendarmerie Nationale'],
                ];
        
                // Insertion des données dans la table `services`
                Service::insert($services);
    }
}
