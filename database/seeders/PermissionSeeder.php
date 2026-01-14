<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        
        $groupedPermissions = [
            'Menu Principals' => [
                
                'Gestion Parc Autos',
                'Gestion Parc Armements',
                'Gestion Parc Informatiques',
                'Gestion Parc Transmissions',
                'Gestion Parc Casernement',
                'Gestion options',
                'Gestion parametres',
                'Gestion Acceuil Parc Auto',
                'Gestion Acceuil Parc Armement',
                
            ],
            'Menu Paramètres' => [
                'Gerer roles',
                'Gerer permissions',
                'Gerer utilisateurs',
                'Historiques activite',
            ],
            'Menu Options' => [
                'Gerer services',
                'Gerer marques',
                'Gerer modeles',
                'Gerer types',
                'Gerer types informatique',
                'Gerer grades',
                'Gerer permis',
                'Gerer initiales',
                'Gerer categories',
                'Gerer calibrearmes',
                'Gerer typearmes',
                'Gerer marquearmes',
            ],
            'Menu Parc Auto' => [
                'Gestion vehicules',
                'Gestion maintenances',
                'Gestion conducteurs',
                'Gestion affectations',
                'Gestion bons',
                'Gestion etat_besoins',
            ],
            'Menu Parc Armement' => [
                'Gestion armes',
                'Gestion materiel specifique',
                'Gestion munition',
                'Gestion approvisionement Munition',
                'Gestion chargeurs',
                'Gestion approvisionement chargeurs',
                'Gestion bons armement',
                'Gestion affectation armement',
                'Gestion etat_besoins armement',
            ],
            'Acceuil Parc Auto' => [
                'Total véhicules',
                'Véhicules maintenance',
                'Véhicules réparé',
                'Total conducteur',
                'Bilan véhicules',
                'Bilan état besoins',
            ],
            'Acceuil Parc Armement' => [
                'Total Armes',
                'Total Chargeurs',
                'Total Munitions',
                'Total Mat Spécifique',
                'Bilan Armements',
                'Bilan état besoins arme',
            ],
            'Utilisateurs' => [
                'suivie connexion',
                'Total utilisateurs',
                'Utilisateurs activé',
                'Utilisateurs désactivé',
                'créer utilisateurs',
                'Assigne rôles',
                'modifier utilisateurs',
                'supprimer utilisateurs',
                'active utilisateurs',
            ],
            'Rôles' => [
                'créer rôles',
                'modifier rôles',
                'supprimer rôles',
            ],
            'Permissions' => [
                'créer permissions',
                'modifier permissions',
                'supprimer permissions',
            ],
            'services' => [
                'créer services',
                'modifier services',
                'supprimer services',
            ],
            'marques' => [
                'créer marques',
                'modifier marques',
                'supprimer marques',
            ],
            'modeles' => [
                'créer modeles',
                'modifier modeles',
                'supprimer modeles',
            ],
            'types' => [
                'créer types',
                'modifier types',
                'supprimer types',
            ],
            'types Materiel Informatique' => [
                'créer types informatique',
                'modifier types informatique',
                'supprimer types informatique',
            ],
            'grades' => [
                'créer grades',
                'modifier grades',
                'supprimer grades',
            ],
            'permis' => [
                'créer permis',
                'modifier permis',
                'supprimer permis',
            ],
            'categories des Armes' => [
                'créer categories',
                'modifier categories',
                'supprimer categories',
            ],
            'Calibres des Armes' => [
                'créer calibrearmes',
                'modifier calibrearmes',
                'supprimer calibrearmes',
            ],

            'types d\'armes' => [
                'créer typearmes',
                'modifier typearmes',
                'supprimer typearmes',
            ],

             'marques d\'armes' => [
                'créer marquearmes',
                'modifier marquearmes',
                'supprimer marquearmes',
             ],

            'vehicules' => [
                'créer vehicules',
                'modifier vehicules',
                'supprimer vehicules',
                'liste vehicules',
                'action vehicules',
                'show vehicules',
            ],

            'maintenances' => [
                'créer maintenances',
                'modifier maintenances',
                'supprimer maintenances',
                'liste maintenances',
                'action maintenances',
                'show maintenances',
            ],
            'conducteurs' => [
                'créer conducteurs',
                'modifier conducteurs',
                'supprimer conducteurs',
                'liste conducteurs',
                'action conducteurs',
                'show conducteurs',
            ],
            'initiales' => [
                'créer initiales',
                'modifier initiales',
                'liste initiales',
                'action initiales',
                'show initiales',
            ],

            'affectations' => [
                'créer affectations',
                'modifier affectations',
                'supprimer affectations',
                'liste affectations',
                'action affectations',
                'show affectations',
                'reintegration',
            ],
            'etat de besoins' => [
                'créer etat_besoins',
                'modifier etat_besoins',
                'supprimer etat_besoins',
                'liste etat_besoins',
                'Imprimer etat_besoins',
                'action etat_besoins',
                'show etat_besoins',
                'valider etat_besoins',
            ],
            'bons' => [
                'créer bons',
                'Ajout bon',
                'modifier bons',
                'supprimer bons',
                'liste bons',
                'action bons',
                'Imprimer bons',
                'show bons',
                'reintegrer',
            ],
            'Materiel Informatique' => [
                'Materiel Informatique',
                'créer Materiel Informatique',
                'liste Materiel Informatique',
                'modifier Materiel Informatique',
                'supprimer Materiel Informatique',
                'show Materiel Informatique',
            ],
            'Gestion Armes' => [
                'créer Armes',
                'liste Armes',
                'modifier Armes',
                'action Armes',
                'supprimer Armes',
                'show Armes',
            ],
            'Gestion matériel spécifique Armes' => [
                'créer matériel spécifique',
                'action matériel spécifique',
                'liste matériel spécifique',
                'modifier matériel spécifique',
                'supprimer matériel spécifique',
                'show matériel spécifique',
            ],
            'Gestion Munitions' => [
                'créer Munitions',
                'liste Munitions',
                'action Munitions',
                'modifier Munitions',
                'supprimer Munitions',
                'show Munitions',
            ],
            'Approvisionement Munitions' => [
                'créer approvisionement Munitions',
                'liste approvisionement Munitions',
                'action approvisionement Munitions',
                'modifier approvisionement Munitions',
                'supprimer approvisionement Munitions',
                'show approvisionement Munitions',
            ],
            'Gestion Chargeurs' => [
                'action Chargeurs',
                'créer Chargeurs',
                'liste Chargeurs',
                'modifier Chargeurs',
                'supprimer Chargeurs',
                'show Chargeurs',
            ],
            'Approvisionnement Chargeurs' => [
                'action approvision chargeurs',
                'créer approvision chargeurs',
                'liste approvision chargeurs',
                'modifier approvision chargeurs',
                'supprimer approvision chargeurs',
                'show approvision chargeurs',
            ],
            'Gestion Etat besoins armes' => [
                'créer Etat besoins armes',
                'liste Etat besoins armes',
                'action Etat besoins armes',
                'valider Etat besoins armes',
                'Imprimer Etat besoins armes',
                'modifier Etat besoins armes',
                'supprimer Etat besoins armes',
                'show Etat besoins armes',
            ],
            'Gestion Bon armes' => [
                'action Bon armes',
                'créer Bon armes',
                'liste Bon armes',
                'modifier Bon armes',
                'supprimer Bon armes',
                'imprime Bon armes',
                'reintegrer Bon armes',
                'show Bon armes',
            ],
            'Gestion affectation armes' => [
                'action Affectation armes',
                'créer Affectation armes',
                'liste Affectation armes',
                'modifier Affectation armes',
                'imprime Affectation armes',
                'supprimer Affectation armes',
                'show Affectation armes',
            ],
        ];

        foreach ($groupedPermissions as $group => $permissions) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate([
                    'name' => $permission,
                    'group_name' => $group, // décommente si tu as cette colonne dans la table
                ]);
                
            }
        }

        // Donner toutes les permissions à l'admin
        $user = User::where('email', 'admin@admin.com')->first();
        if ($user) {
            $allPermissions = collect($groupedPermissions)->flatten()->toArray();
            $user->givePermissionTo($allPermissions);
            $user->assignRole('admin','utilisateur');
        }
    }
}
