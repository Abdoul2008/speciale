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
        User::firstOrCreate([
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
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'commandant d\'unité', // Par exemple
                'service_id' => 7,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@cdu.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('commandant d\'unité','utilisateur'); // Assigner le rôle "Admin_parc_auto"

                    // Création d'un nouvel utilisateur
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'Trésorié', // Par exemple
                'service_id' => 6,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@tresorie.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Trésorié','utilisateur'); // Assigner le rôle "Admin_parc_auto"

            

                    // Création d'un nouvel utilisateur
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'Parc Auto', // Par exemple
                'service_id' => 4,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parcauto.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production d'utilisateur
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin_parc_auto','utilisateur'); // Assigner le rôle "Admin_parc_auto"

                    // Création d'un nouvel utilisateur
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'Parc Armement', // Par exemple
                'service_id' => 3,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parcarmema.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin_parc_armement','utilisateur'); // Assigner le rôle "Admin_parc_auto"

                    // Création d'un nouvel utilisateur
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'Parc Info', // Par exemple
                'service_id' => 1,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parcinfo.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin_parc_informatique','utilisateur'); // Assigner le rôle "utilisateur"




                    // Création d'un nouvel utilisateur
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'Parc Transmission', // Par exemple
                'service_id' => 2,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parctrans.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin_parc_transmission','utilisateur'); // Assigner le rôle "Admin_parc_auto"

                    // Création d'un nouvel utilisateur
            User::firstOrCreate([
                'name' => 'Admin',
                'prename' => 'Parc Casernement', // Par exemple
                'service_id' => 5,
                'phone' => '+226 70 11 11 11',
                'sexe' => 'M',
                'date' => now(),
                'statut' => 'A',
                'email' => 'admin@parccasernement.gov',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'), // Utiliser un mot de passe sécurisé en production
                'created_by' => auth()->id(), // 👈 Très important
            ])->assignRole('Admin casernement','utilisateur'); // Assigner le rôle "Admin_parc_auto"

    }
}
