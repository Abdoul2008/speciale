<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                // Tableau des données à insérer
        $grades = [
            ['libelleGrade' => 'GND 2C',     'nomGrade' => 'Gendarme de 2e classe'],
            ['libelleGrade' => 'MDL',        'nomGrade' => 'Marechal Des Logis'],
            ['libelleGrade' => 'MDC',        'nomGrade' => 'Marechal Des Logis-chef'],
            ['libelleGrade' => 'ADJ',        'nomGrade' => 'Adjudant'],
            ['libelleGrade' => 'ADC',      'nomGrade' => 'Adjudant-chef'],
            ['libelleGrade' => 'ACM',        'nomGrade' => 'Adjudant-chef major'],
            ['libelleGrade' => 'SLT',        'nomGrade' => 'Sous-lieutenant'],
            ['libelleGrade' => 'LT',         'nomGrade' => 'Lieutenant'],
            ['libelleGrade' => 'CNE',        'nomGrade' => 'Capitaine'],
            ['libelleGrade' => 'CDT',        'nomGrade' => 'Commandant'],
            ['libelleGrade' => 'LCL',        'nomGrade' => 'Lieutenant-colonel'],
            ['libelleGrade' => 'COL',        'nomGrade' => 'Colonel'],
            ['libelleGrade' => 'COL MAJ',    'nomGrade' => 'Colonel-major'],
            ['libelleGrade' => 'GBG',        'nomGrade' => 'Général de brigade'],
            ['libelleGrade' => 'GDI',        'nomGrade' => 'Général de division'],
            ['libelleGrade' => 'GCA',        'nomGrade' => 'Général de corps d\'armée'],
            ['libelleGrade' => 'GA',         'nomGrade' => 'Général d\'armée'],
        ];
        
                // Insertion des données dans la table `services`
                Grade::insert($grades);
    }
}
