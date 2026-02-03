<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CalibreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $calibres = [
        //     ['nomCalibrearme' => '9mm', 'obsCalibrearme' => 'Calibre populaire utilisé dans les pistolets et mitraillettes'],
        //     ['nomCalibrearme' => '7.62x39mm', 'obsCalibrearme' => 'Calibre utilisé notamment dans les fusils AK-47'],
        //     ['nomCalibrearme' => '5.56x45mm NATO', 'obsCalibrearme' => 'Utilisé dans les fusils d’assaut de l’OTAN comme le M16'],
        //     ['nomCalibrearme' => '45 ACP', 'obsCalibrearme' => 'Munitions de gros calibre pour pistolets comme le Colt M1911'],
        //     ['nomCalibrearme' => '40 S&W', 'obsCalibrearme' => 'Calibre utilisé par certaines forces de l’ordre'],
        //     ['nomCalibrearme' => '12 Gauge', 'obsCalibrearme' => 'Calibre standard pour fusils de chasse à pompe'],
        //     ['nomCalibrearme' => '7.62x51mm NATO', 'obsCalibrearme' => 'Utilisé dans les fusils de précision et d’assaut militaires'],
        //     ['nomCalibrearme' => '22 LR', 'obsCalibrearme' => 'Calibre léger utilisé pour l’entraînement et la chasse légère'],
        //     ['nomCalibrearme' => '38 Special', 'obsCalibrearme' => 'Calibre classique pour revolvers'],
        //     ['nomCalibrearme' => '10mm Auto', 'obsCalibrearme' => 'Calibre puissant pour armes de poing, souvent pour auto-défense'],
        //     ['nomCalibrearme' => '5.7x28mm', 'obsCalibrearme' => 'Utilisé dans le pistolet FN Five-seven et le P90'],
        // ];


        // foreach ($calibres as $calibre) {
        //     DB::table('calibres')->insert([
        //         'nomCalibrearme' => $calibre['nomCalibrearme'],
        //         'obsCalibrearme' => $calibre['obsCalibrearme'],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }
    }
}
