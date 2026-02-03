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
            'Dashboard' => [

                'Acceuil Parc Auto',
                'Acceuil Parc Armement',
                'Acceuil Parc Informatique',
                'Acceuil Transmission',
                'Acceuil Casernement',
                'Acceuil Trésorié',
                'Acceuil Utilisateur',

            ],
            'Menu Principals' => [

                'Gestion Parc Autos',
                'Gestion Parc Armements',
                'Gestion Parc Informatiques',
                'Gestion Parc Transmission',
                'Gestion Parc Casernement',
                'Gestion options',
                'Gestion parametres',
            ],

            'Menu Paramètres' => [
                'Gerer roles',
                'Gerer permissions',
                'Gerer utilisateurs',
                'Historiques activite',
            ],

            'Utilisateurs' => [
                'suivie connexion',
                'Acceuil Utilisateurs',
                'Utilisateurs activé',
                'Utilisateurs désactivé',
                'créer utilisateurs',
                'Assigne rôles',
                'modifier utilisateurs',
                'supprimer utilisateurs',
                'active utilisateurs',
            ],
            'CDU' => [
                'CDU',
                'voir CDU',
                'valider CDU',
                'rejeter CDU',
                'mettre en cours CDU',
            ],
            'Trésorier' => [
                'Trésorier',
                'voir besoins validés',
                'consulter besoins véhicules',
                'consulter besoins armement',
                'consulter besoins informatiques',
                'imprimer besoins validés',
                'valider paiements',
                'voir paiements validés',
                'Gestion Clôture Exercice',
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

            'Options admin' => [
                'Gerer services',
                'Gerer grades',
                'Gerer initiales',
            ],

            'services' => [
                'créer services',
                'modifier services',
                'supprimer services',
            ],
            'grades' => [
                'créer grades',
                'modifier grades',
                'supprimer grades',
            ],
            'initiales' => [
                'créer initiales',
                'modifier initiales',
                'liste initiales',
                'action initiales',
                'show initiales',
            ],

            'Options generales' => [
                'Gerer marques vehicules',
                'Gerer modeles vehicules',
                'Gerer types vehicules',
                'Gerer permis vehicules',
                'Gerer categories vehicules',
                'Gerer calibrearmes',
                'Gerer typearmes',
                'Gerer marquearmes',
                'Gerer types informatique',
                'Gerer types transmission',
            ],

            'Menu Parc Auto' => [
                'Gestion vehicules',
                'Gestion maintenances',
                'Gestion conducteurs',
                'Gestion affectations',
                'Gestion bons',
                'Gestion etat_besoins',
            ],

            'marques vehicules' => [
                'créer marques',
                'modifier marques',
                'supprimer marques',
            ],
            'modeles vehicules' => [
                'créer modeles',
                'modifier modeles',
                'supprimer modeles',
            ],
            'types vehicules' => [
                'créer types',
                'modifier types',
                'supprimer types',
            ],
            'permis vehicules' => [
                'créer permis',
                'modifier permis',
                'supprimer permis',
            ],
            'Création vehicules' => [
                'créer vehicules',
                'modifier vehicules',
                'supprimer vehicules',
                'liste vehicules',
                'action vehicules',
                'show vehicules',
            ],

            'maintenances vehicules' => [
                'créer maintenances',
                'modifier maintenances',
                'supprimer maintenances',
                'liste maintenances',
                'action maintenances',
                'show maintenances',
            ],
            'conducteurs vehicules' => [
                'créer conducteurs',
                'modifier conducteurs',
                'supprimer conducteurs',
                'liste conducteurs',
                'action conducteurs',
                'show conducteurs',
            ],
            'affectations vehicules' => [
                'créer affectations',
                'modifier affectations',
                'supprimer affectations',
                'liste affectations',
                'action affectations',
                'show affectations',
                'reintegration',
            ],
            'etat de besoins vehicules' => [
                'créer etat_besoins',
                'modifier etat_besoins',
                'supprimer etat_besoins',
                'liste etat_besoins',
                'Imprimer etat_besoins',
                'action etat_besoins',
                'show etat_besoins',
                'valider etat_besoins',
            ],
            'bons vehicules' => [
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

            'Menu Parc Armement' => [
                'Gestion armes',
                'Gestion materiel specifique',
                'Gestion munition',
                'Gestion accessoires',
                'Gestion approvisionement Munition',
                'Gestion chargeurs',
                'Gestion approvisionement chargeurs',
                'Gestion bons armement',
                'Gestion affectation armement',
                'Gestion etat_besoins armement',
                'Gestion maintenances armes',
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

            'categories des munitions' => [
                'Gerer categories munitions',
                'créer categories munitions',
                'modifier categories munitions',
                'supprimer categories munitions',
                'action categories munitions',
                'show categories munitions',
            ],

            'calibres des categories munitions' => [
                'Gerer calibres categories munitions',
                'créer calibres categories munitions',
                'modifier calibres categories munitions',
                'supprimer calibres categories munitions',
                'action calibres categories munitions',
                'show calibres categories munitions',
            ],

             'Gestion Armes' => [
                'créer Armes',
                'liste Armes',
                'modifier Armes',
                'action Armes',
                'supprimer Armes',
                'show Armes',
            ],
            'Gestion Accessoires' => [
                'créer accessoires',
                'liste accessoires',
                'modifier accessoires',
                'action accessoires',
                'supprimer accessoires',
                'show accessoires',
            ],
            'Approvisionement Accessoires' => [
                'action approvision accessoires',
                'créer approvision accessoires',
                'liste approvision accessoires',
                'modifier approvision accessoires',
                'Approvisionement Accessoires',
                'supprimer approvision accessoires',
                'show approvision accessoires',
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
            'types Materiel Informatique' => [
                'créer types informatique',
                'modifier types informatique',
                'supprimer types informatique',
            ],

            'Materiel Informatique' => [
                'action informatiques',
                'Materiel Informatique',
                'créer Materiel Informatique',
                'liste Materiel Informatique',
                'modifier informatiques',
                'supprimer informatiques',
                'show informatiques',
            ],
            'Maintenance Informatique' => [
                'Maintenance Informatique',
                'créer Maintenance Informatique',
                'liste Maintenance Informatique',
                'modifier Maintenance Informatique',
                'supprimer Maintenance Informatique',
                'show Maintenance Informatique',
                'changer statut Maintenance Informatique',
            ],
            'Caractéristiques Matériel Informatique' => [
                'Caractéristiques Matériel Informatique',
                'créer Caractéristiques Matériel Informatique',
                'liste Caractéristiques Matériel Informatique',
                'modifier Caractéristiques Matériel Informatique',
                'supprimer Caractéristiques Matériel Informatique',
                'show Caractéristiques Matériel Informatique',
            ],
            'Affectations Informatique' => [
                'Affectations Informatique',
                'créer Affectations Informatique',
                'liste Affectations Informatique',
                'modifier Affectations Informatique',
                'supprimer Affectations Informatique',
                'show Affectations Informatique',
                'reintegrer Affectations Informatique',
            ],
            'Gestion Etat besoins informatiques' => [
                'Gestion Etat besoins informatiques',
                'créer Etat besoins informatiques',
                'liste Etat besoins informatiques',
                'action Etat besoins informatiques',
                'valider Etat besoins informatiques',
                'Imprimer Etat besoins informatiques',
                'modifier Etat besoins informatiques',
                'supprimer Etat besoins informatiques',
                'show Etat besoins informatiques',
            ],
            'types Materiel Transmission' => [
                'créer types transmission',
                'modifier types transmission',
                'supprimer types transmission',
            ],
            'Materiel Transmission' => [
                'action transmission',
                'Materiel Transmission',
                'créer Materiel Transmission',
                'liste Materiel Transmission',
                'modifier Materiel Transmission',
                'supprimer Materiel Transmission',
                'show Materiel Transmission',
            ],
            'Maintenance Transmission' => [
                'Maintenance Transmission',
                'créer Maintenance Transmission',
                'liste Maintenance Transmission',
                'modifier Maintenance Transmission',
                'supprimer Maintenance Transmission',
                'show Maintenance Transmission',
                'changer statut Maintenance Transmission',
            ],
            'Etat Besoin Transmission' => [
                'Etat Besoin Transmission',
                'créer Etat Besoin Transmission',
                'liste Etat Besoin Transmission',
                'modifier Etat Besoin Transmission',
                'supprimer Etat Besoin Transmission',
                'show Etat Besoin Transmission',
                'valider Etat Besoin Transmission',
                'rejeter Etat Besoin Transmission',
                'imprimer Etat Besoin Transmission',
            ],
            'Affectations Transmission' => [
                'Affectations Transmission',
                'créer Affectations Transmission',
                'liste Affectations Transmission',
                'modifier Affectations Transmission',
                'supprimer Affectations Transmission',
                'show Affectations Transmission',
                'reintegrer Affectations Transmission',
            ],

            'Gestion Pannes Casernement' => [
                'créer Panne',
                'liste Panne',
                'modifier Panne',
                'supprimer Panne',
                'show Panne',
                'action Panne',
                'créer Besoin',
                'valider Panne',
                'dashboard Panne',
            ],
            'Gestion Besoins Casernement' => [
                'créer Besoins Casernement',
                'liste Besoins Casernement',
                'modifier Besoins Casernement',
                'supprimer Besoins Casernement',
                'show Besoins Casernement',
            ],
            'Gestion Missions' => [
                'mission.view',
                'mission.create',
                'mission.edit',
                'mission.delete',
            ],
            'Traitement Missions' => [
                'mission.mes-demandes',
                'mission.traiter',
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
