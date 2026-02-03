# Module de Gestion des Pannes - Parc Casernement

## Vue d'ensemble

Ce module permet aux services de déclarer les défaillances au niveau de leur parc casernement et de créer des états de besoin liés à ces pannes pour commander les pièces nécessaires à la réparation.

## Fonctionnalités

### 1. Déclaration de Panne
- **Qui ?** Tout utilisateur authentifié de son service
- **Quoi ?** Déclarer une défaillance sur un matériel
- **Informations requises :**
  - Service concerné
  - Type de matériel (Informatique, Transmission, Véhicule, Armement, Infrastructure, Mobilier, Équipement, Autre)
  - Matériel concerné (optionnel)
  - Numéro de série (optionnel)
  - Description détaillée de la panne
  - Niveau d'urgence (Faible, Moyen, Urgent, Critique)
  - Date de constat (optionnel)
  - Coût estimé (optionnel)
  - Photos (optionnel, max 5MB par photo)
  - Documents (optionnel, max 10MB par fichier)
  - Observations complémentaires (optionnel)

### 2. Suivi des Pannes
- **Code unique** : Chaque panne reçoit un code unique (PAN-ANNÉE-NUMÉRO)
- **Statuts disponibles :**
  - `Déclarée` : Panne nouvellement déclarée
  - `En analyse` : Diagnostic en cours
  - `Besoin créé` : État de besoin créé pour commander les pièces
  - `En attente d'appro` : En attente des pièces de rechange
  - `En réparation` : Réparation en cours
  - `Résolue` : Panne résolue
  - `Clôturée` : Panne clôturée administrativement

### 3. Création d'État de Besoin
- **Quand ?** Après la déclaration d'une panne et son analyse
- **Processus :**
  1. Accéder à la fiche de la panne
  2. Cliquer sur "Créer État de Besoin"
  3. Remplir les informations :
     - Désignation de la pièce/matériel
     - Quantité nécessaire
     - Prix unitaire (optionnel)
     - Observations
  4. Le système calcule automatiquement le prix total
  5. L'état de besoin est lié à la panne
  6. Le statut de la panne passe automatiquement à "Besoin créé"

### 4. Gestion des Documents
- **Photos** : Ajouter des photos de la panne pour documenter visuellement
- **Documents** : Joindre factures, devis, rapports techniques, etc.
- **Suppression** : Possibilité de supprimer photos et documents (permission requise)

### 5. Tableau de Bord
- Vue d'ensemble des pannes
- Statistiques :
  - Total des pannes
  - Pannes déclarées
  - Pannes en cours
  - Pannes résolues
  - Pannes urgentes non résolues
- Pannes urgentes/critiques
- Pannes récentes

### 6. Filtres et Recherche
- Filtrer par statut
- Filtrer par niveau d'urgence
- Filtrer par type de matériel
- Filtrer par service (pour les admins)
- Filtrer par période (date début/fin)

## Permissions Requises

Les permissions suivantes doivent être créées dans le système :

- `créer Panne` : Permet de déclarer une nouvelle panne
- `show Panne` : Permet de voir les détails d'une panne
- `modifier Panne` : Permet de modifier une panne existante
- `supprimer Panne` : Permet de supprimer une panne (seulement si aucun besoin n'est lié)
- `créer Besoin` : Permet de créer un état de besoin lié à une panne

## Routes Disponibles

### Routes principales
- `GET /pannes/dashboard` - Tableau de bord des pannes
- `GET /pannes` - Liste des pannes
- `GET /pannes/create` - Formulaire de déclaration
- `POST /pannes` - Enregistrer une panne
- `GET /pannes/{id}` - Détails d'une panne
- `GET /pannes/{id}/edit` - Formulaire de modification
- `PUT /pannes/{id}` - Mettre à jour une panne
- `DELETE /pannes/{id}` - Supprimer une panne

### Routes pour les états de besoin
- `GET /pannes/{id}/creer-besoin` - Formulaire de création de besoin
- `POST /pannes/{id}/store-besoin` - Enregistrer le besoin

### Routes pour les documents
- `DELETE /pannes/{id}/photos/{index}` - Supprimer une photo
- `DELETE /pannes/{id}/documents/{index}` - Supprimer un document

## Structure de la Base de Données

### Table `pannes`
```sql
- id (bigint, PK)
- code_panne (string, unique) : Code unique PAN-YYYY-NNNN
- service_id (FK services)
- user_id (FK users) : Utilisateur ayant déclaré
- type_materiel (enum)
- materiel_concerne (string, nullable)
- numero_serie (string, nullable)
- description_panne (text)
- niveau_urgence (enum)
- statut (enum)
- date_declaration (datetime)
- date_constat (datetime, nullable)
- date_resolution (datetime, nullable)
- diagnostic (text, nullable)
- solution_appliquee (text, nullable)
- observations (text, nullable)
- cout_estime (decimal, nullable)
- cout_reel (decimal, nullable)
- photos (json, nullable) : Tableau d'URLs
- documents (json, nullable) : Tableau d'objets {nom, path}
- created_at, updated_at, deleted_at
```

### Modifications table `besoins`
```sql
- type_besoin (enum) : 'normal', 'panne', 'urgence'
- panne_id (FK pannes, nullable)
- service_id (FK services, nullable)
```

## Modèles et Relations

### Modèle `Panne`
- **Relations :**
  - `belongsTo(Service)` : Service concerné
  - `belongsTo(User)` : Utilisateur ayant déclaré
  - `hasMany(Besoin)` : États de besoin liés
  
- **Scopes :**
  - `declarees()` : Pannes déclarées
  - `enCours()` : Pannes en cours de traitement
  - `resolues()` : Pannes résolues ou clôturées
  - `urgentes()` : Pannes urgentes ou critiques
  - `parService($id)` : Pannes d'un service spécifique

- **Méthodes métier :**
  - `genererCodePanne()` : Génère un code unique
  - `estResolue()` : Vérifie si résolue
  - `estUrgente()` : Vérifie si urgente
  - `peutCreerBesoin()` : Vérifie si un besoin peut être créé
  - `dureeDepuisDeclaration()` : Calcule la durée en jours

### Modèle `Besoin`
- **Nouvelles relations :**
  - `belongsTo(Panne)` : Panne liée
  - `belongsTo(Service)` : Service demandeur

## Installation et Configuration

### 1. Exécuter les migrations
```bash
php artisan migrate
```

### 2. Créer les permissions
```php
// Dans un seeder ou via tinker
Permission::create(['name' => 'créer Panne']);
Permission::create(['name' => 'show Panne']);
Permission::create(['name' => 'modifier Panne']);
Permission::create(['name' => 'supprimer Panne']);
// La permission 'créer Besoin' existe déjà normalement
```

### 3. Attribuer les permissions aux rôles
```php
$role = Role::findByName('admin');
$role->givePermissionTo(['créer Panne', 'show Panne', 'modifier Panne', 'supprimer Panne']);
```

### 4. Configurer le stockage (si pas déjà fait)
```bash
php artisan storage:link
```

## Utilisation

### Workflow typique

1. **Déclaration de la panne**
   - Un utilisateur constate une défaillance
   - Il accède à `/pannes/create`
   - Remplit le formulaire avec tous les détails
   - Ajoute photos/documents si nécessaire
   - Soumet la déclaration
   - Un code unique est généré (ex: PAN-2026-0001)

2. **Analyse de la panne**
   - Le responsable consulte les détails
   - Met à jour le statut en "En analyse"
   - Ajoute un diagnostic si nécessaire

3. **Création de l'état de besoin**
   - Une fois le diagnostic établi
   - Clic sur "Créer État de Besoin"
   - Saisie des pièces/matériels nécessaires
   - Validation
   - Le statut passe à "Besoin créé"

4. **Suivi de la réparation**
   - Mise à jour du statut selon l'avancement
   - "En attente d'appro" → "En réparation" → "Résolue"
   - Ajout du coût réel et de la solution appliquée
   - Clôture de la panne

## Restrictions de Sécurité

- Les utilisateurs non-admin ne voient que les pannes de leur service
- Suppression impossible si des besoins sont liés
- Photos limitées à 5MB
- Documents limités à 10MB
- Soft delete activé pour traçabilité

## Améliorations Futures

- [ ] Notifications par email lors de changement de statut
- [ ] Export PDF des fiches de panne
- [ ] Statistiques avancées et graphiques
- [ ] Historique des modifications
- [ ] Affectation de techniciens
- [ ] Gestion des garanties
- [ ] Planning de maintenance préventive
- [ ] Import/export Excel

## Support

Pour toute question ou problème, contacter l'administrateur système.
