# Module de Gestion des Pannes - Parc Casernement

## Description

Ce module permet aux services de déclarer les défaillances du matériel du Parc Casernement et de créer des états de besoin associés pour la réparation.

## Fonctionnalités

### 1. Déclaration de Panne
- Déclaration par service
- Catégorisation par type de matériel (informatique, transmission, véhicule, armement, infrastructure, mobilier, équipement, autre)
- Niveau d'urgence (faible, moyen, urgent, critique)
- Upload de photos et documents
- Estimation des coûts
- Code unique généré automatiquement (PAN-2026-0001)

### 2. Suivi des Pannes
- Statuts de suivi :
  - `declaree` : Panne vient d'être déclarée
  - `en_analyse` : En cours d'analyse
  - `besoin_cree` : État de besoin créé
  - `en_attente_appro` : En attente d'approvisionnement
  - `en_reparation` : En cours de réparation
  - `resolue` : Panne résolue
  - `cloturee` : Dossier clôturé

### 3. Gestion des États de Besoin
- Création automatique d'un état de besoin lié à la panne
- Traçabilité complète entre panne et besoin
- Type de besoin spécifique "panne"

### 4. Tableau de Bord
- Vue d'ensemble des pannes (total, déclarées, en cours, résolues)
- Alertes sur les pannes urgentes
- Liste des pannes récentes
- Statistiques par service

### 5. Filtres et Recherche
- Filtrage par statut, urgence, type de matériel, service, dates
- Export et impression possibles

## Structure de la Base de Données

### Table `pannes`
```sql
- id
- code_panne (unique, ex: PAN-2026-0001)
- service_id (foreign key -> services)
- user_id (foreign key -> users)
- type_materiel (enum)
- materiel_concerne
- numero_serie
- description_panne (text)
- niveau_urgence (enum)
- statut (enum)
- date_declaration, date_constat, date_resolution
- diagnostic, solution_appliquee, observations
- cout_estime, cout_reel
- photos (json), documents (json)
- timestamps, soft_deletes
```

### Table `besoins` (colonnes ajoutées)
```sql
- type_besoin (normal, panne, urgence)
- panne_id (foreign key -> pannes)
- service_id (foreign key -> services)
```

## Modèles et Relations

### Modèle `Panne`
- Relations :
  - `belongsTo(Service)`
  - `belongsTo(User)` - Déclarant
  - `hasMany(Besoin)` - États de besoin liés

### Modèle `Besoin`
- Nouvelles relations :
  - `belongsTo(Service)`
  - `belongsTo(Panne)`

### Modèle `Service`
- Nouvelles relations :
  - `hasMany(Panne)`
  - `hasMany(Besoin)`

## Contrôleur `PanneController`

### Méthodes principales :
- `index()` : Liste des pannes avec filtres
- `create()` : Formulaire de déclaration
- `store()` : Enregistrement d'une panne
- `show()` : Détails d'une panne
- `edit()` / `update()` : Modification
- `destroy()` : Suppression
- `creerBesoin()` : Formulaire de création d'état de besoin
- `storeBesoin()` : Enregistrement de l'état de besoin
- `dashboard()` : Tableau de bord des pannes
- `deletePhoto()` / `deleteDocument()` : Suppression de fichiers

## Permissions

Les permissions suivantes ont été ajoutées dans le `PermissionSeeder` :

```php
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
]
```

## Routes

### Routes principales :
```php
GET  /pannes/dashboard           - Tableau de bord
GET  /pannes                     - Liste des pannes
GET  /pannes/create              - Formulaire de déclaration
POST /pannes                     - Enregistrement
GET  /pannes/{panne}             - Détails
GET  /pannes/{panne}/edit        - Formulaire de modification
PUT  /pannes/{panne}             - Mise à jour
DELETE /pannes/{panne}           - Suppression

GET  /pannes/{panne}/creer-besoin    - Formulaire état de besoin
POST /pannes/{panne}/store-besoin    - Enregistrement état de besoin

DELETE /pannes/{panne}/photos/{index}    - Suppression photo
DELETE /pannes/{panne}/documents/{index} - Suppression document
```

## Vues Blade

### Fichiers créés :
1. `resources/views/pannes/index.blade.php` - Liste avec filtres
2. `resources/views/pannes/create.blade.php` - Formulaire de déclaration
3. `resources/views/pannes/show.blade.php` - Détails de la panne
4. `resources/views/pannes/creer-besoin.blade.php` - Création d'état de besoin
5. `resources/views/pannes/dashboard.blade.php` - Tableau de bord

### Layout utilisé :
Toutes les vues étendent `@extends('index')` (layout principal de l'application)

## Installation

### 1. Exécuter les migrations :
```bash
php artisan migrate
```

Cela créera :
- Table `pannes`
- Colonnes additionnelles dans `besoins` (panne_id, service_id, type_besoin)

### 2. Exécuter le seeder pour les permissions :
```bash
php artisan db:seed --class=PermissionSeeder
```

### 3. Créer les dossiers de stockage :
```bash
php artisan storage:link
```

Les uploads seront stockés dans :
- `storage/app/public/pannes/photos/`
- `storage/app/public/pannes/documents/`

## Utilisation

### Workflow typique :

1. **Un service déclare une panne** :
   - Accès via menu Parc Casernement > Pannes
   - Remplir le formulaire de déclaration
   - Joindre photos/documents si nécessaire
   - Statut initial : "declaree"

2. **Analyse de la panne** :
   - Mise à jour du diagnostic
   - Changement de statut : "en_analyse"

3. **Création de l'état de besoin** :
   - Clic sur "Créer État de Besoin"
   - Saisie des articles nécessaires
   - Statut panne : "besoin_cree"
   - L'état de besoin est lié à la panne

4. **Suivi jusqu'à résolution** :
   - Mise à jour des statuts au fur et à mesure
   - Ajout de la solution appliquée
   - Saisie du coût réel
   - Statut final : "resolue" ou "cloturee"

### Badges visuels :
- **Urgence** : Faible (vert), Moyen (bleu), Urgent (orange), Critique (rouge)
- **Statut** : Codes couleurs selon l'avancement

### Filtres disponibles :
- Par statut
- Par niveau d'urgence
- Par type de matériel
- Par service (pour les admins)
- Par période (date début/fin)

## Sécurité

- Middleware `auth` obligatoire sur toutes les routes
- Permissions granulaires via `can:` middleware
- Les utilisateurs non-admin ne voient que les pannes de leur service
- Soft delete sur les pannes (récupération possible)
- Validation des uploads (taille, type de fichiers)

## Notes importantes

- Le code panne est unique et auto-généré
- Une panne ne peut être supprimée si elle a des besoins associés
- Les photos sont limitées à 5MB par fichier
- Les documents sont limités à 10MB par fichier
- La durée depuis déclaration est calculée automatiquement

## Améliorations futures possibles

- Notifications par email lors de la déclaration d'une panne urgente
- Export PDF des fiches de panne
- Statistiques avancées (coûts moyens, délais de résolution, etc.)
- Planification de maintenance préventive
- Historique des pannes par matériel
- Intégration avec un système de ticketing

## Support

Pour toute question ou problème, contacter l'équipe de développement.
