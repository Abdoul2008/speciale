<?php

namespace Database\Seeders;

use App\Models\Permi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $permis = [
            [
                'nomPermi' => 'Permis A1',
                'obsPermi' => 'Autorise la conduite de vélomoteurs ou cyclomoteurs dont la cylindrée est comprise entre 50 et 125 cm³.',
            ],
            [
                'nomPermi' => 'Permis A',
                'obsPermi' => 'Concerne les motocyclettes dont la cylindrée est supérieure à 125 cm³.',
            ],
            [
                'nomPermi' => 'Permis B1',
                'obsPermi' => 'Destiné aux véhicules à trois roues (tricycles) d\'un poids maximal de 400 kg.',
            ],
            [
                'nomPermi' => 'Permis B',
                'obsPermi' => 'Permet de conduire des voitures particulières ou des véhicules utilitaires légers dont le PTAC ne dépasse pas 3,5 tonnes.',
            ],
            [
                'nomPermi' => 'Permis C',
                'obsPermi' => 'Autorise la conduite de véhicules de transport de marchandises dont le PTAC est supérieur à 3,5 tonnes.',
            ],
            [
                'nomPermi' => 'Permis D',
                'obsPermi' => 'Concerne les véhicules destinés au transport en commun de personnes, tels que les autobus et autocars.',
            ],
            [
                'nomPermi' => 'Permis E',
                'obsPermi' => 'Permet de conduire des ensembles de véhicules (tracteur + remorque) lorsque la remorque a un PTAC supérieur à 750 kg.',
            ],
            [
                'nomPermi' => 'Validité',
                'obsPermi' => 'La durée de validité des permis varie selon les catégories et l\'âge du conducteur. Les permis lourds (C, D, E) peuvent nécessiter des renouvellements plus fréquents.',
            ],
            [
                'nomPermi' => 'Procédures administratives',
                'obsPermi' => 'Duplicata en cas de perte, échange de permis étranger contre un permis burkinabè, ou extension pour ajouter une nouvelle catégorie.',
            ],
        ];

        // Insertion des données dans la table `services`
                Permi::insert($permis);
    
    }
}
