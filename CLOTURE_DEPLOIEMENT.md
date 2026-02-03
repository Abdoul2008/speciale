# Guide de Déploiement - Module de Clôture d'Année

## 📋 Prérequis

Avant de déployer le module de clôture, assurez-vous que :

- [x] Laravel 10.x est installé et fonctionnel
- [x] PHP 8.1+ est installé
- [x] Base de données PostgreSQL est configurée
- [x] Package `barryvdh/laravel-dompdf` est installé (déjà présent)
- [x] Package `spatie/laravel-permission` est installé (déjà présent)
- [x] L'utilisateur a les droits d'écriture sur `storage/`

## 🚀 Étapes de Déploiement

### Étape 1 : Vérifier les Fichiers

Assurez-vous que tous les fichiers suivants sont présents :

#### Contrôleur
```bash
app/Http/Controllers/ClotureAnneeController.php
```

#### Modèle
```bash
app/Models/ClotureAnnee.php
```

#### Migration
```bash
database/migrations/2026_01_26_082803_create_clotures_annee_table.php
```

#### Vues
```bash
resources/views/tresorerie/cloture/index.blade.php
resources/views/tresorerie/cloture/create.blade.php
resources/views/tresorerie/cloture/show.blade.php
resources/views/tresorerie/cloture/suivi.blade.php
resources/views/tresorerie/cloture/pdf.blade.php
```

#### Routes
Vérifiez dans `routes/web.php` :
```php
Route::middleware(['auth', 'can:Acceuil Trésorié'])->prefix('tresorerie')->name('cloture-annee.')->group(function() {
    Route::get('/cloture-annee', [\App\Http\Controllers\ClotureAnneeController::class, 'index'])->name('index');
    Route::get('/cloture-annee/create', [\App\Http\Controllers\ClotureAnneeController::class, 'create'])->name('create');
    Route::post('/cloture-annee', [\App\Http\Controllers\ClotureAnneeController::class, 'store'])->name('store');
    Route::get('/cloture-annee/{id}', [\App\Http\Controllers\ClotureAnneeController::class, 'show'])->name('show');
    Route::get('/cloture-annee-suivi', [\App\Http\Controllers\ClotureAnneeController::class, 'suivi'])->name('suivi');
    Route::get('/cloture-annee/{id}/export-pdf', [\App\Http\Controllers\ClotureAnneeController::class, 'exportPdf'])->name('export-pdf');
});
```

### Étape 2 : Exécuter la Migration

```bash
# Vérifier l'état des migrations
php artisan migrate:status

# Exécuter la migration
php artisan migrate

# Vérifier que la table a été créée
php artisan tinker
>>> \DB::table('clotures_annee')->count();
```

### Étape 3 : Vérifier les Permissions

```bash
php artisan tinker
```

```php
# Vérifier que la permission existe
>>> \Spatie\Permission\Models\Permission::where('name', 'Acceuil Trésorié')->first();

# Si la permission n'existe pas, la créer
>>> \Spatie\Permission\Models\Permission::create(['name' => 'Acceuil Trésorié']);

# Assigner la permission au rôle Trésorié
>>> $role = \Spatie\Permission\Models\Role::where('name', 'Trésorié')->first();
>>> $role->givePermissionTo('Acceuil Trésorié');
```

### Étape 4 : Nettoyer le Cache

```bash
# Nettoyer tous les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimiser pour la production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Étape 5 : Tester le Module

#### Test Manuel
1. Connectez-vous avec un compte ayant le rôle "Trésorié"
2. Allez sur : `http://votre-domaine/tresorerie/cloture-annee`
3. Vérifiez que la page s'affiche correctement
4. Cliquez sur "Nouvelle Clôture"
5. Vérifiez la prévisualisation des statistiques
6. Testez la création d'une clôture
7. Testez l'export PDF

#### Tests Automatisés
```bash
# Tous les tests
php artisan test

# Tests spécifiques au module
php artisan test --filter ClotureAnnee

# Avec affichage détaillé
php artisan test --filter ClotureAnnee --verbose
```

### Étape 6 : Vérifier les Permissions de Fichiers

```bash
# Linux/Mac
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Ou avec votre utilisateur
chown -R votre-utilisateur:www-data storage bootstrap/cache
```

## 🔍 Vérifications Post-Déploiement

### 1. Base de Données
```sql
-- Vérifier la structure de la table
SELECT column_name, data_type 
FROM information_schema.columns 
WHERE table_name = 'clotures_annee';

-- Vérifier les contraintes
SELECT constraint_name, constraint_type 
FROM information_schema.table_constraints 
WHERE table_name = 'clotures_annee';
```

### 2. Routes
```bash
# Lister toutes les routes du module
php artisan route:list | grep cloture-annee
```

Résultat attendu :
```
GET|HEAD  tresorerie/cloture-annee .................. cloture-annee.index
GET|HEAD  tresorerie/cloture-annee/create ........... cloture-annee.create
POST      tresorerie/cloture-annee .................. cloture-annee.store
GET|HEAD  tresorerie/cloture-annee/{id} ............. cloture-annee.show
GET|HEAD  tresorerie/cloture-annee-suivi ............ cloture-annee.suivi
GET|HEAD  tresorerie/cloture-annee/{id}/export-pdf .. cloture-annee.export-pdf
```

### 3. Vues
```bash
# Compiler les vues pour vérifier les erreurs
php artisan view:clear
php artisan view:cache
```

### 4. Logs
```bash
# Vérifier les logs en temps réel
tail -f storage/logs/laravel.log
```

## ⚠️ Résolution de Problèmes

### Problème : "Table 'clotures_annee' doesn't exist"

**Solution :**
```bash
php artisan migrate
```

### Problème : "Permission denied" lors de l'export PDF

**Solution :**
```bash
chmod -R 775 storage
```

### Problème : "This action is unauthorized"

**Solution :**
```bash
php artisan tinker
>>> $user = User::find(ID_UTILISATEUR);
>>> $user->givePermissionTo('Acceuil Trésorié');
```

### Problème : Routes non trouvées

**Solution :**
```bash
php artisan route:clear
php artisan route:cache
```

### Problème : Vues ne s'affichent pas correctement

**Solution :**
```bash
php artisan view:clear
php artisan config:clear
```

### Problème : PDF ne se génère pas

**Solution :**
```bash
# Vérifier que DomPDF est installé
composer show barryvdh/laravel-dompdf

# Réinstaller si nécessaire
composer require barryvdh/laravel-dompdf
```

## 📊 Monitoring

### Logs à Surveiller

1. **Création de clôture**
```bash
grep "Clôture année" storage/logs/laravel.log
```

2. **Exports PDF**
```bash
grep "Export PDF clôture" storage/logs/laravel.log
```

3. **Erreurs**
```bash
grep "ERROR" storage/logs/laravel.log | tail -20
```

### Activités Utilisateur

Vérifier dans la table `activities` :
```sql
SELECT * FROM activities 
WHERE action LIKE '%clôture%' 
ORDER BY created_at DESC 
LIMIT 10;
```

## 🔐 Sécurité

### Checklist de Sécurité

- [x] CSRF activé sur tous les formulaires
- [x] Middleware d'authentification en place
- [x] Permissions vérifiées (Spatie)
- [x] Validation des données entrantes
- [x] Transactions de base de données
- [x] Logs d'activité activés
- [x] Contraintes d'unicité sur l'année
- [x] Pas de suppression possible des clôtures

### Audit des Permissions

```bash
php artisan tinker
```

```php
# Lister tous les utilisateurs avec la permission
>>> User::permission('Acceuil Trésorié')->get(['id', 'name', 'email']);

# Vérifier un utilisateur spécifique
>>> User::find(ID)->hasPermissionTo('Acceuil Trésorié');
```

## 📈 Performance

### Optimisations Recommandées

1. **Cache des routes en production**
```bash
php artisan route:cache
```

2. **Cache des configurations**
```bash
php artisan config:cache
```

3. **Optimisation de l'autoloader**
```bash
composer dump-autoload --optimize
```

4. **Index de base de données**
```sql
-- Déjà créé dans la migration
CREATE INDEX idx_clotures_annee ON clotures_annee(annee);
```

## 🎯 Checklist Finale

Avant de considérer le déploiement comme terminé :

- [ ] La migration a été exécutée avec succès
- [ ] La table `clotures_annee` existe dans la base de données
- [ ] Les permissions sont configurées correctement
- [ ] Les routes sont accessibles (vérifier avec `route:list`)
- [ ] Un utilisateur peut accéder à la page principale
- [ ] Une clôture de test peut être créée
- [ ] L'export PDF fonctionne
- [ ] Les tests automatisés passent
- [ ] Les logs ne montrent pas d'erreurs
- [ ] Le menu sidebar affiche le lien vers la clôture
- [ ] La documentation est accessible aux utilisateurs

## 📞 Support

En cas de problème persistant :

1. Vérifier les logs : `storage/logs/laravel.log`
2. Vérifier la configuration : `.env`
3. Vérifier les permissions des fichiers
4. Lancer les tests : `php artisan test --filter ClotureAnnee`
5. Consulter la documentation : `CLOTURE_README.md`

## 🎉 Déploiement Réussi !

Si toutes les étapes ci-dessus ont été complétées avec succès, le module de clôture d'année est maintenant opérationnel !

**Prochaines actions recommandées :**
1. Former les utilisateurs à l'utilisation du module
2. Planifier la première clôture d'année
3. Mettre en place une sauvegarde régulière des clôtures
4. Monitorer l'utilisation pendant les premières semaines

---

**Date** : 26 janvier 2026  
**Version** : 1.0.0  
**Statut** : ✅ Prêt pour Production
