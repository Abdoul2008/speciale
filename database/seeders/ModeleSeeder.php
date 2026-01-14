<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ModeleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modeles = [
            ['nomMod' => 'Peugeot 208', 'obsMod' => 'Modèle compact de la marque Peugeot, avec un design moderne et une faible consommation'],
            ['nomMod' => 'Peugeot 3008', 'obsMod' => 'SUV compact de Peugeot, combinant confort et performance'],
            ['nomMod' => 'Peugeot 508', 'obsMod' => 'Berline haut de gamme avec une finition soignée et des équipements modernes'],
            ['nomMod' => 'Citroën C3', 'obsMod' => 'Véhicule citadin avec un design unique et une conduite agréable'],
            ['nomMod' => 'Citroën C4 Cactus', 'obsMod' => 'SUV urbain offrant une expérience de conduite dynamique et un design audacieux'],
            ['nomMod' => 'Renault Clio', 'obsMod' => 'Véhicule populaire avec une conduite agile et un intérieur spacieux'],
            ['nomMod' => 'Renault Mégane', 'obsMod' => 'Berline avec un design moderne et des technologies avancées'],
            ['nomMod' => 'Renault Captur', 'obsMod' => 'SUV urbain offrant une polyvalence et une conduite confortable'],
            ['nomMod' => 'BMW Série 3', 'obsMod' => 'Berline sportive de BMW, idéale pour les conducteurs recherchant la performance et le confort'],
            ['nomMod' => 'BMW X5', 'obsMod' => 'SUV de luxe offrant une expérience de conduite tout-terrain avec un intérieur haut de gamme'],
            ['nomMod' => 'Mercedes-Benz Classe A', 'obsMod' => 'Voiture compacte de luxe avec des technologies de pointe et un design élégant'],
            ['nomMod' => 'Mercedes-Benz Classe C', 'obsMod' => 'Berline haut de gamme offrant confort et performance'],
            ['nomMod' => 'Audi A3', 'obsMod' => 'Véhicule compact avec une qualité de construction supérieure et des technologies avancées'],
            ['nomMod' => 'Audi Q5', 'obsMod' => 'SUV de luxe avec une conduite agile et une finition soignée'],
            ['nomMod' => 'Volkswagen Golf', 'obsMod' => 'Voiture compacte et polyvalente avec une conduite agréable et un intérieur spacieux'],
            ['nomMod' => 'Volkswagen Passat', 'obsMod' => 'Berline de grande taille alliant confort, technologie et performance'],
            ['nomMod' => 'Volkswagen Tiguan', 'obsMod' => 'SUV compact offrant une conduite dynamique et une consommation maîtrisée'],
            ['nomMod' => 'Ford Fiesta', 'obsMod' => 'Voiture citadine au design sportif et à la conduite agile'],
            ['nomMod' => 'Ford Focus', 'obsMod' => 'Compacte offrant une expérience de conduite agréable avec des équipements modernes'],
            ['nomMod' => 'Ford Mustang', 'obsMod' => 'Voiture sportive emblématique avec un moteur puissant et un design audacieux'],
            ['nomMod' => 'Chevrolet Camaro', 'obsMod' => 'Voiture de sport iconique avec une performance impressionnante'],
            ['nomMod' => 'Chevrolet Malibu', 'obsMod' => 'Berline intermédiaire offrant confort et performance'],
            ['nomMod' => 'Toyota Corolla', 'obsMod' => 'Véhicule fiable et économique avec un design moderne'],
            ['nomMod' => 'Toyota Yaris', 'obsMod' => 'Compacte idéale pour la ville avec une conduite agréable et une faible consommation'],
            ['nomMod' => 'Honda Civic', 'obsMod' => 'Compacte avec une grande fiabilité et une expérience de conduite agréable'],
            ['nomMod' => 'Honda CR-V', 'obsMod' => 'SUV compact offrant un confort optimal et un espace intérieur généreux'],
            ['nomMod' => 'Nissan Juke', 'obsMod' => 'SUV urbain au design unique et à la conduite dynamique'],
            ['nomMod' => 'Nissan Qashqai', 'obsMod' => 'SUV polyvalent alliant confort, performance et technologie'],
            ['nomMod' => 'Mazda MX-5', 'obsMod' => 'Roadster léger et sportif, offrant une expérience de conduite pure'],
            ['nomMod' => 'Mazda 3', 'obsMod' => 'Véhicule compact avec une conduite dynamique et un design raffiné'],
            ['nomMod' => 'Mitsubishi Outlander', 'obsMod' => 'SUV offrant une grande polyvalence et une performance tout-terrain'],
            ['nomMod' => 'Subaru Impreza', 'obsMod' => 'Voiture compacte offrant une excellente traction et une conduite stable'],
            ['nomMod' => 'Subaru Forester', 'obsMod' => 'SUV avec une grande capacité tout-terrain et un intérieur spacieux'],
            ['nomMod' => 'Hyundai Tucson', 'obsMod' => 'SUV compact avec un design moderne et une conduite confortable'],
            ['nomMod' => 'Hyundai i30', 'obsMod' => 'Compacte avec une bonne consommation de carburant et un intérieur pratique'],
            ['nomMod' => 'Kia Sportage', 'obsMod' => 'SUV compact offrant confort et technologie à un prix abordable'],
            ['nomMod' => 'Kia Ceed', 'obsMod' => 'Compacte avec une finition soignée et une conduite agréable'],
            ['nomMod' => 'Tesla Model 3', 'obsMod' => 'Voiture électrique compacte offrant des performances exceptionnelles et une autonomie impressionnante'],
            ['nomMod' => 'Tesla Model S', 'obsMod' => 'Berline électrique de luxe avec des performances de haut niveau'],
            ['nomMod' => 'Land Rover Discovery', 'obsMod' => 'SUV tout-terrain de luxe avec une capacité exceptionnelle'],
            ['nomMod' => 'Land Rover Range Rover', 'obsMod' => 'SUV de luxe offrant confort, performance et technologie'],
            ['nomMod' => 'Jaguar F-Type', 'obsMod' => 'Voiture de sport de luxe avec des performances exceptionnelles'],
            ['nomMod' => 'Mini Cooper', 'obsMod' => 'Compacte emblématique avec une conduite agile et un design unique'],
            ['nomMod' => 'Rolls-Royce Phantom', 'obsMod' => 'Berline de luxe avec un confort absolu et des finitions exceptionnelles'],
            ['nomMod' => 'Bentley Continental GT', 'obsMod' => 'Voiture de luxe de grand tourisme avec des performances remarquables'],
            ['nomMod' => 'McLaren 720S', 'obsMod' => 'Supercar avec des performances de pointe et un design aérodynamique'],
            ['nomMod' => 'Volvo XC90', 'obsMod' => 'SUV de luxe offrant confort, technologie et sécurité avancée'],
            ['nomMod' => 'Volvo S90', 'obsMod' => 'Berline de luxe avec une conduite raffinée et une technologie de sécurité avancée'],
            ['nomMod' => 'Aston Martin DB11', 'obsMod' => 'Voiture de sport de luxe offrant des performances exceptionnelles et un confort optimal'],
        ];
        
        

        foreach ($modeles as $modele) {
            DB::table('modeles')->insert([
                'nomMod' => $modele['nomMod'],
                'obsMod' => $modele['obsMod'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
