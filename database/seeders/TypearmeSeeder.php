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
            ['nomTypearme' => 'Armes Collectives', 'libelleTypearme' => 'Armes Collectives à tir rapide utilisée par les forces de sécurité'],
            ['nomTypearme' => 'Armes Individuelles', 'libelleTypearme' => 'Arme Individuelles à barillet, simple et robuste'],
            ['nomTypearme' => 'Armes d’épaule', 'libelleTypearme' => 'Arme d’épaule semi-automatique ou automatique utilisée en combat'],
            ['nomTypearme' => 'Armes de Poing', 'libelleTypearme' => 'Arme de Poing à tir rapide utilisée par les forces de sécurité'],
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
