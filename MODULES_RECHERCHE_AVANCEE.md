# 🔍 Modules de Recherche Avancée

## 📦 Vue d'ensemble

Ce projet dispose maintenant de **deux modules de recherche avancée complets** permettant des recherches complexes et précises sur le parc automobile et le parc armement.

## 🚗 Parc Automobile - Recherche Avancée

### Route d'accès
```
GET /utilisateur/parc-auto/recherche
```

### Fonctionnalités principales
- ✅ **Checkboxes pour états multiples** : Bon, Moyen, Mauvais, En panne
- 🔧 **Sélection multiple** : Types, Marques, Modèles
- 📅 **4 intervalles de dates** : Fabrication, Affectation, Maintenance, Création
- 👥 **Filtres d'affectation** : Conducteurs multiples, Services multiples
- 🔨 **Statuts de maintenance** : En attente, En cours, Terminé, Aucune
- 📤 **Export** : PDF, Excel, TXT

### Fichiers
- **Contrôleur** : `app/Http/Controllers/Utilisateur/RechercheVehiculeController.php`
- **Vue** : `resources/views/utilisateur/parc-auto/recherche.blade.php`
- **Vue PDF** : `resources/views/utilisateur/parc-auto/export-pdf.blade.php`
- **Documentation** : `RECHERCHE_AVANCEE_PARC_AUTO.md`

### Critères de recherche
1. N° Chassis, Immatriculation, Couleur
2. États (checkboxes multiples)
3. Types, Marques, Modèles (checkboxes multiples)
4. Date de fabrication (intervalle)
5. Statut d'affectation (checkboxes)
6. Conducteurs (sélection multiple)
7. Services (sélection multiple)
8. Date d'affectation (intervalle)
9. Statut de maintenance (checkboxes)
10. Type de panne
11. Date de maintenance (intervalle)
12. Provenance

## 🔫 Parc Armement - Recherche Avancée

### Route d'accès
```
GET /utilisateur/parc-armement/recherche
```

### Fonctionnalités principales
- ✅ **Checkboxes pour états multiples** : Bon, Moyen, Mauvais, Hors Service
- 🎯 **Sélection multiple** : Catégories, Types, Marques, Calibres
- 📅 **3 intervalles de dates** : Création arme, Affectation, Enregistrement système
- 👥 **Filtres d'affectation** : Utilisateurs multiples, Services multiples
- 📝 **Recherche texte** : N° Série, Couleur, Provenance, Observation
- 📤 **Export** : PDF, Excel, TXT

### Fichiers
- **Contrôleur** : `app/Http/Controllers/Utilisateur/RechercheArmementController.php`
- **Vue** : `resources/views/utilisateur/parc-armement/recherche.blade.php`
- **Vue PDF** : `resources/views/utilisateur/parc-armement/export-pdf.blade.php`
- **Documentation** : `RECHERCHE_AVANCEE_ARMEMENT.md`

### Critères de recherche
1. N° Série, Couleur, Provenance
2. États (checkboxes multiples)
3. Catégories (checkboxes multiples)
4. Types d'armes (checkboxes multiples)
5. Marques (checkboxes multiples)
6. Calibres (checkboxes multiples)
7. Date de création de l'arme (intervalle)
8. Statut d'affectation (checkboxes)
9. Utilisateurs (sélection multiple)
10. Services (sélection multiple)
11. Date d'affectation (intervalle)
12. Date d'enregistrement système (intervalle)
13. Observation

## 🎨 Design Commun

### Interface utilisateur
- **Sections organisées** avec titres et icônes
- **Checkboxes stylisées** avec hover effects
- **Listes scrollables** (max 250px) pour catégories multiples
- **Badges colorés** pour les états
- **Groupes de dates** visuellement distincts
- **Résumé des critères actifs** en haut des résultats

### Expérience utilisateur
- **Select2** pour les sélections multiples (Ctrl+Click)
- **Pagination** automatique (20 résultats par page)
- **Tri personnalisable** (colonnes et ordre)
- **Messages d'aide** pour guider l'utilisateur
- **Responsive design** pour tous écrans

## 📊 Exports

### Formats disponibles
Les deux modules supportent 3 formats d'export :

#### 1. PDF 📄
- Mise en page landscape (paysage)
- En-têtes et badges colorés
- Total des résultats
- Nom de fichier avec timestamp

#### 2. Excel 📊
- Format .xlsx
- Toutes colonnes exportées
- Auto-dimensionnement des colonnes
- Formattage propre

#### 3. TXT 📝
- Format texte brut
- Séparateurs visuels
- Facile à lire
- Compatible tous systèmes

## 🔧 Architecture Technique

### Contrôleurs
Les deux contrôleurs suivent la même structure :

```php
class RechercheXxxController extends Controller
{
    public function index()          // Affiche le formulaire
    public function search(Request)  // Effectue la recherche
    public function export(Request)  // Gère les exports
    private function exportPdf()     // Export PDF
    private function exportExcel()   // Export Excel
    private function exportTxt()     // Export TXT
}
```

### Gestion des filtres
- **Checkboxes multiples** : `whereIn()` pour listes
- **Intervalles de dates** : `where()` avec opérateurs `>=` et `<=`
- **Affectations** : `whereHas()` pour relations
- **Statuts combinés** : Logique OR/AND selon sélection

### Session
Les paramètres de recherche sont stockés en session :
```php
session(['recherche_vehicule' => $request->all()]);
session(['recherche_armement' => $request->all()]);
```

Cela permet de conserver les filtres lors des exports.

## 🎯 Routes

### Parc Automobile
```php
Route::get('/parc-auto/recherche', 
    [RechercheVehiculeController::class, 'index'])
    ->name('parc-auto.recherche');
    
Route::post('/parc-auto/recherche', 
    [RechercheVehiculeController::class, 'search'])
    ->name('parc-auto.recherche.search');
    
Route::post('/parc-auto/export', 
    [RechercheVehiculeController::class, 'export'])
    ->name('parc-auto.export');
```

### Parc Armement
```php
Route::get('/parc-armement/recherche', 
    [RechercheArmementController::class, 'index'])
    ->name('parc-armement.recherche');
    
Route::post('/parc-armement/recherche', 
    [RechercheArmementController::class, 'search'])
    ->name('parc-armement.recherche.search');
    
Route::post('/parc-armement/export', 
    [RechercheArmementController::class, 'export'])
    ->name('parc-armement.export');
```

## 📚 Documentation

Chaque module dispose de sa documentation détaillée :

- **Parc Auto** : [RECHERCHE_AVANCEE_PARC_AUTO.md](RECHERCHE_AVANCEE_PARC_AUTO.md)
- **Armement** : [RECHERCHE_AVANCEE_ARMEMENT.md](RECHERCHE_AVANCEE_ARMEMENT.md)

## 💡 Exemples d'utilisation

### Recherche simple
```
État : Cocher "Bon"
→ Résultat : Tous les éléments en bon état
```

### Recherche par intervalle
```
Date de fabrication : De 2020-01-01 À 2025-12-31
→ Résultat : Éléments fabriqués sur cette période
```

### Recherche complexe
```
États : "Bon" + "Moyen"
Types : Plusieurs types cochés
Services : Plusieurs services sélectionnés
Date d'affectation : De 2025-06-01 À 2026-01-31
→ Résultat : Intersection de tous ces critères
```

## 🔐 Sécurité

- **Middleware auth** : Utilisateur connecté requis
- **Permissions** : Vérification des droits d'accès
- **Validation** : Entrées utilisateur validées
- **SQL Injection** : Protection via Eloquent ORM
- **CSRF Protection** : Tokens sur tous les formulaires

## 🚀 Performances

### Optimisations
- **Eager Loading** : `with()` pour charger relations
- **Pagination** : Limite de 20 résultats par page
- **Index DB** : Sur colonnes fréquemment recherchées
- **Cache sessions** : Paramètres stockés pour exports

### Recommandations
- Ajouter index sur : `etat`, `numero_serie/chassis`
- Monitorer requêtes N+1 avec Laravel Debugbar
- Envisager cache Redis pour recherches fréquentes

## 📈 Statistiques

### Capacités de recherche

#### Parc Automobile
- **12 critères** de recherche différents
- **4 types de sélections** multiples
- **4 intervalles** de dates
- **Combinaisons** : Quasi-infinies

#### Parc Armement
- **13 critères** de recherche différents
- **4 types de sélections** multiples (catégories, types, marques, calibres)
- **3 intervalles** de dates
- **Combinaisons** : Quasi-infinies

## 🔄 Évolutions futures

### Fonctionnalités potentielles
1. **Recherches sauvegardées** : Enregistrer filtres favoris
2. **Partage de recherches** : Lien partageable avec critères
3. **Rapports planifiés** : Export automatique périodique
4. **Graphiques** : Visualisation des résultats
5. **Export PDF avancé** : Graphiques et statistiques
6. **API REST** : Endpoint pour recherches externes
7. **Recherche full-text** : PostgreSQL full-text search
8. **Filtres intelligents** : Suggestions basées sur l'historique

## 👥 Équipe

**Développement** : Équipe technique  
**Date de création** : 30 janvier 2026  
**Version** : 1.0

## 📞 Support

Pour toute question, suggestion ou problème :
- Consulter la documentation spécifique de chaque module
- Contacter l'équipe technique
- Créer un ticket de support

---

**Note** : Ces modules de recherche avancée représentent une amélioration majeure de l'expérience utilisateur et de la gestion des parcs. Ils permettent des recherches complexes impossibles avec les formulaires standards.
