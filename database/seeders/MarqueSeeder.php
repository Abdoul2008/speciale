<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarqueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marques = [
            ['nomM' => 'Peugeot', 'obsM' => 'Année de fabrication 1810'],
            ['nomM' => 'Citroën', 'obsM' => 'Année de fabrication 1919'],
            ['nomM' => 'Renault', 'obsM' => 'Année de fabrication 1899'],
            ['nomM' => 'DS Automobiles', 'obsM' => 'Année de fabrication 2014'],
            ['nomM' => 'Bugatti', 'obsM' => 'Année de fabrication 1909'],
            ['nomM' => 'Volkswagen', 'obsM' => 'Année de fabrication 1937'],
            ['nomM' => 'Audi', 'obsM' => 'Année de fabrication 1909'],
            ['nomM' => 'BMW', 'obsM' => 'Année de fabrication 1916'],
            ['nomM' => 'Mercedes-Benz', 'obsM' => 'Année de fabrication 1926'],
            ['nomM' => 'Porsche', 'obsM' => 'Année de fabrication 1931'],
            ['nomM' => 'Opel', 'obsM' => 'Année de fabrication 1862'],
            ['nomM' => 'Smart', 'obsM' => 'Année de fabrication 1994'],
            ['nomM' => 'Fiat', 'obsM' => 'Année de fabrication 1899'],
            ['nomM' => 'Alfa Romeo', 'obsM' => 'Année de fabrication 1910'],
            ['nomM' => 'Lancia', 'obsM' => 'Année de fabrication 1906'],
            ['nomM' => 'Ferrari', 'obsM' => 'Année de fabrication 1947'],
            ['nomM' => 'Lamborghini', 'obsM' => 'Année de fabrication 1963'],
            ['nomM' => 'Maserati', 'obsM' => 'Année de fabrication 1914'],
            ['nomM' => 'Iveco', 'obsM' => 'Année de fabrication 1975'],
            ['nomM' => 'Toyota', 'obsM' => 'Année de fabrication 1937'],
            ['nomM' => 'Honda', 'obsM' => 'Année de fabrication 1948'],
            ['nomM' => 'Nissan', 'obsM' => 'Année de fabrication 1933'],
            ['nomM' => 'Mazda', 'obsM' => 'Année de fabrication 1920'],
            ['nomM' => 'Mitsubishi', 'obsM' => 'Année de fabrication 1870'],
            ['nomM' => 'Subaru', 'obsM' => 'Année de fabrication 1953'],
            ['nomM' => 'Suzuki', 'obsM' => 'Année de fabrication 1909'],
            ['nomM' => 'Lexus', 'obsM' => 'Année de fabrication 1989'],
            ['nomM' => 'Infiniti', 'obsM' => 'Année de fabrication 1989'],
            ['nomM' => 'Ford', 'obsM' => 'Année de fabrication 1903'],
            ['nomM' => 'Chevrolet', 'obsM' => 'Année de fabrication 1911'],
            ['nomM' => 'Dodge', 'obsM' => 'Année de fabrication 1900'],
            ['nomM' => 'RAM', 'obsM' => 'Année de fabrication 2010'],
            ['nomM' => 'Jeep', 'obsM' => 'Année de fabrication 1941'],
            ['nomM' => 'Tesla', 'obsM' => 'Année de fabrication 2003'],
            ['nomM' => 'GMC', 'obsM' => 'Année de fabrication 1911'],
            ['nomM' => 'Cadillac', 'obsM' => 'Année de fabrication 1902'],
            ['nomM' => 'Lincoln', 'obsM' => 'Année de fabrication 1917'],
            ['nomM' => 'Buick', 'obsM' => 'Année de fabrication 1899'],
            ['nomM' => 'Chrysler', 'obsM' => 'Année de fabrication 1925'],
            ['nomM' => 'Hyundai', 'obsM' => 'Année de fabrication 1967'],
            ['nomM' => 'Kia', 'obsM' => 'Année de fabrication 1944'],
            ['nomM' => 'Genesis', 'obsM' => 'Année de fabrication 2015'],
            ['nomM' => 'Land Rover', 'obsM' => 'Année de fabrication 1948'],
            ['nomM' => 'Jaguar', 'obsM' => 'Année de fabrication 1935'],
            ['nomM' => 'Mini', 'obsM' => 'Année de fabrication 1959'],
            ['nomM' => 'Rolls-Royce', 'obsM' => 'Année de fabrication 1906'],
            ['nomM' => 'Bentley', 'obsM' => 'Année de fabrication 1919'],
            ['nomM' => 'Aston Martin', 'obsM' => 'Année de fabrication 1913'],
            ['nomM' => 'McLaren', 'obsM' => 'Année de fabrication 1985'],
            ['nomM' => 'Lotus', 'obsM' => 'Année de fabrication 1952'],
            ['nomM' => 'Volvo', 'obsM' => 'Année de fabrication 1927'],
            ['nomM' => 'Skoda', 'obsM' => 'Année de fabrication 1895'],
            ['nomM' => 'SEAT', 'obsM' => 'Année de fabrication 1950'],
            ['nomM' => 'Cupra', 'obsM' => 'Année de fabrication 2018'],
            ['nomM' => 'Dacia', 'obsM' => 'Année de fabrication 1966'],
            ['nomM' => 'Tata', 'obsM' => 'Année de fabrication 1945'],
            ['nomM' => 'BYD', 'obsM' => 'Année de fabrication 1995'],
            ['nomM' => 'NIO', 'obsM' => 'Année de fabrication 2014'],
            ['nomM' => 'Geely', 'obsM' => 'Année de fabrication 1986'],
        ];
        

        foreach ($marques as $marque) {
            DB::table('marques')->insert([
                'nomM' => $marque['nomM'],
                'obsM' => $marque['obsM'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
