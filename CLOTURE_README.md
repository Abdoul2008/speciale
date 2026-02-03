# Module de Clôture d'Année

## Vue d'ensemble

Le module de clôture d'année permet d'archiver automatiquement toutes les statistiques annuelles du système de gestion. Une fois une année clôturée, le dashboard principal affiche uniquement les données de l'année en cours, tandis que les archives restent consultables.

## Fonctionnalités

### 1. Clôture d'Année
- **Archive automatique** de toutes les statistiques de l'année précédente
- **Capture des données** pour les 4 modules :
  - Véhicules (besoins validés et montants)
  - Armement (besoins validés et montants)
  - Informatique (besoins validés et montants)
  - Transmission (besoins validés et montants)
- **Besoins mensuels** : détail mois par mois des besoins validés
- **Traçabilité** : enregistrement de l'utilisateur et de la date de clôture
- **Commentaire optionnel** pour documenter la clôture

### 2. Consultation des Archives
- **Vue détaillée** de chaque année clôturée
- **Statistiques globales** par module
- **Détail mensuel** des besoins validés
- **Informations de clôture** (date, utilisateur, commentaire)

### 3. Suivi des Clôtures
- **Vue d'ensemble** de toutes les années clôturées
- **Accès rapide** aux détails de chaque archive
- **Statistiques résumées** par année

## Accès au Module

### Permissions Requises
- Permission : `Acceuil Trésorié`
- Accessible uniquement aux utilisateurs du département Trésorerie

### Navigation
1. Depuis le dashboard principal → Menu Trésorerie → Clôture d'Année
2. URL directe : `/tresorerie/cloture-annee`

## Utilisation

### Effectuer une Clôture

#### Étape 1 : Accéder au formulaire
1. Rendez-vous sur la page de clôture
2. Cliquez sur **"Nouvelle Clôture"**
3. Le système affiche automatiquement l'année à clôturer (année N-1)

#### Étape 2 : Vérifier les statistiques
Le système affiche une prévisualisation des statistiques qui seront archivées :
- Nombre total de besoins validés par module
- Montants totaux dépensés par module
- Total général de l'année

#### Étape 3 : Confirmer la clôture
1. Ajoutez un **commentaire optionnel** pour documenter cette clôture
2. **Cochez la case de confirmation** (obligatoire)
3. Cliquez sur **"Clôturer l'Année"**
4. Confirmez dans la boîte de dialogue

> ⚠️ **ATTENTION** : Cette action est **irréversible**. Une fois clôturée, une année ne peut plus être modifiée.

### Consulter une Archive

#### Méthode 1 : Depuis l'historique
1. Page principale de clôture
2. Section "Historique des Clôtures"
3. Cliquez sur l'icône œil de l'année souhaitée

#### Méthode 2 : Depuis le suivi
1. Cliquez sur "Consulter le Suivi"
2. Sélectionnez une carte d'année
3. Cliquez sur "Voir le Détail"

### Interpréter les Données

#### Statistiques Globales
Pour chaque module, vous trouverez :
- **Nombre total** : nombre de besoins validés dans l'année
- **Montant total** : somme des montants de tous les besoins validés

#### Besoins Mensuels
Le tableau détaillé présente pour chaque mois :
- Nombre de besoins validés par module
- Montant des besoins validés par module
- Les mois sans activité sont marqués par "-"

## Structure de la Base de Données

### Table : `clotures_annee`

```sql
CREATE TABLE clotures_annee (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    annee YEAR UNIQUE NOT NULL,
    date_cloture DATE NOT NULL,
    cloture_par BIGINT NOT NULL,
    stats_vehicules JSON,
    stats_armement JSON,
    stats_informatique JSON,
    stats_transmission JSON,
    besoins_mensuels JSON,
    commentaire TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (cloture_par) REFERENCES users(id)
);
```

### Structure JSON des Statistiques

#### stats_vehicules, stats_armement, stats_informatique, stats_transmission
```json
{
    "total_nombre": 45,
    "total_montant": 125000000
}
```

#### besoins_mensuels
```json
{
    "vehicules": [
        {
            "mois": "2025-01",
            "nombre": 5,
            "montant": 12500000
        }
    ],
    "armement": [...],
    "informatique": [...],
    "transmission": [...]
}
```

## Routes

```php
// Groupe de routes avec middleware d'authentification et permission
Route::middleware(['auth', 'can:Acceuil Trésorié'])->prefix('tresorerie')->name('cloture-annee.')->group(function() {
    Route::get('/cloture-annee', [ClotureAnneeController::class, 'index'])->name('index');
    Route::get('/cloture-annee/create', [ClotureAnneeController::class, 'create'])->name('create');
    Route::post('/cloture-annee', [ClotureAnneeController::class, 'store'])->name('store');
    Route::get('/cloture-annee/{id}', [ClotureAnneeController::class, 'show'])->name('show');
    Route::get('/cloture-annee-suivi', [ClotureAnneeController::class, 'suivi'])->name('suivi');
});
```

## Modèle Eloquent

### Relations
- `cloturePar()` : belongsTo User - Utilisateur ayant effectué la clôture

### Casts Automatiques
```php
'annee' => 'integer',
'date_cloture' => 'date',
'stats_vehicules' => 'array',
'stats_armement' => 'array',
'stats_informatique' => 'array',
'stats_transmission' => 'array',
'besoins_mensuels' => 'array'
```

## Contrôleur

### Méthodes Principales

#### `index()`
- Affiche la page principale de clôture
- Liste les dernières clôtures avec pagination (10 par page)
- Vérifie si l'année courante est déjà clôturée
- Enregistre l'activité utilisateur

#### `create()`
- Affiche le formulaire de clôture
- Vérifie que l'année n'est pas déjà clôturée
- Génère une prévisualisation des statistiques
- Année à clôturer : année courante - 1

#### `store(Request $request)`
- Valide les données du formulaire
- Vérifie l'unicité de la clôture
- Collecte toutes les statistiques de l'année
- Enregistre la clôture dans une transaction
- Enregistre l'activité utilisateur

#### `show($id)`
- Affiche les détails d'une année clôturée
- Charge la relation avec l'utilisateur
- Enregistre l'activité de consultation

#### `suivi()`
- Affiche la vue d'ensemble de toutes les clôtures
- Trie par année décroissante
- Enregistre l'activité utilisateur

#### `getStatsAnnee($annee)` (privée)
- Collecte les statistiques d'une année
- Interroge les 4 tables de besoins
- Filtre uniquement les besoins validés
- Regroupe par mois et calcule les totaux

## Sécurité

### Vérifications Implémentées
1. **Authentification** : middleware `auth`
2. **Autorisation** : permission `Acceuil Trésorié`
3. **Unicité** : impossible de clôturer deux fois la même année
4. **Validation** : validation des données du formulaire
5. **Transaction** : rollback automatique en cas d'erreur
6. **Traçabilité** : enregistrement de toutes les actions (Activity log)

### Données Protégées
- Clôtures existantes en lecture seule
- Aucune modification possible après création
- Aucune suppression possible

## Intégration avec le Dashboard

### Impact sur le Dashboard Principal
Après une clôture d'année :
- Le dashboard affiche uniquement les données de l'année en cours
- Les statistiques des années précédentes sont accessibles via les archives
- Les graphiques et tableaux se réinitialisent pour la nouvelle année

### Filtrage Automatique
Le système filtre automatiquement les données par année :
```php
$debutAnnee = Carbon::now()->startOfYear();
$finAnnee = Carbon::now()->endOfYear();

$besoins = Besoin::whereBetween('created_at', [$debutAnnee, $finAnnee])
    ->whereIn('statut', ['valide', 'validé'])
    ->get();
```

## Activités Enregistrées

Le module enregistre les activités suivantes :
1. **Consultation clôtures** : Accès à la page principale
2. **Formulaire clôture** : Accès au formulaire de création
3. **Clôture année** : Exécution d'une clôture
4. **Consultation archive** : Consultation d'une archive
5. **Suivi clôtures** : Accès à la page de suivi

## Bonnes Pratiques

### Quand Clôturer ?
- **Début d'année civile** (janvier)
- Après validation des derniers besoins de l'année précédente
- Après vérification des données avec tous les départements

### Avant de Clôturer
1. ✅ Vérifier que tous les besoins de l'année sont bien enregistrés
2. ✅ Valider les derniers besoins en attente
3. ✅ Corriger les éventuelles erreurs de saisie
4. ✅ Informer tous les départements de la clôture imminente

### Après la Clôture
1. ✅ Vérifier les statistiques archivées
2. ✅ Informer tous les utilisateurs de la clôture
3. ✅ Exporter les archives pour sauvegarde externe (recommandé)

## Dépannage

### Erreur : "L'année est déjà clôturée"
**Cause** : Tentative de clôturer une année déjà archivée
**Solution** : Vérifier dans l'historique si l'année n'a pas déjà été clôturée

### Erreur lors de la clôture
**Cause** : Problème de connexion à la base de données ou erreur de requête
**Solution** : 
1. Vérifier les logs Laravel (`storage/logs/laravel.log`)
2. Vérifier la connexion à la base de données
3. Contacter l'administrateur système si le problème persiste

### Données manquantes dans l'archive
**Cause** : Besoins non validés au moment de la clôture
**Solution** : 
1. Les besoins doivent avoir le statut "validé" ou "valide"
2. Vérifier que les dates de création correspondent à l'année clôturée

## Migration de la Table

Pour créer la table, exécuter :
```bash
php artisan migrate
```

Pour annuler (ATTENTION : perte de données) :
```bash
php artisan migrate:rollback
```

## Développement Futur

### Fonctionnalités Envisagées
- [ ] Export PDF des archives
- [ ] Export Excel des statistiques
- [ ] Comparaison entre années
- [ ] Graphiques d'évolution annuelle
- [ ] Notifications automatiques de clôture
- [ ] Rapport annuel automatisé

## Support

Pour toute question ou problème :
1. Consulter la documentation Laravel
2. Vérifier les logs d'activité
3. Contacter l'équipe de développement

---

**Version** : 1.0  
**Date de création** : 26 janvier 2026  
**Dernière mise à jour** : 26 janvier 2026
