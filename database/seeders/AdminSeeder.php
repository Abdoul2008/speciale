<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'prename' => 'Admin', // Prénom
            'service_id' => 1, // Service
            'phone' => '+226 70 00 00 00', // Téléphone
            'sexe' => 'M', // Sexe, 'M' pour Masculin, 'F' pour Féminin
            'date' => now(), // Date de naissance (ou date actuelle)
            'statut' => 'A', // Statut, 'A' pour Actif, 'I' pour Inactif
            'email' => 'admin@admin.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // Le mot de passe crypté
            'created_by' => auth()->id(), // 👈 Très important
        ])
        ->assignRole('admin','utilisateur'); // Attribution du rôle 'admin'

                    // Création d'un nouvel utilisateur
            User::create([
                'name' => 'utilisateur',
                'prename' => 'Principal', // Par exemple
                'service_id' => 5,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@ad.com',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('utilisateur'); // Assigner le rôle "utilisateur"


                    // Création d'un nouvel utilisateur
            User::create([
                'name' => 'Admin',
                'prename' => 'Parc Auto', // Par exemple
                'service_id' => 5,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parcauto.com',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production d'utilisateur
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin_parc_auto','admin'); // Assigner le rôle "Admin_parc_auto"


                    // Création d'un nouvel utilisateur
            User::create([
                'name' => 'Admin',
                'prename' => 'Parc Armement', // Par exemple
                'service_id' => 5,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parcarmema.com',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin_parc_armement','admin'); // Assigner le rôle "Admin_parc_auto"
    }
}
