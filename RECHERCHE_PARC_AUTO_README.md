# Module de Recherche Avancée - Parc Automobile

## 📋 Description

Ce module permet d'effectuer des recherches avancées sur le parc automobile avec toutes les combinaisons possibles de filtres et d'exporter les résultats en plusieurs formats (PDF, Excel, TXT).

## ✨ Fonctionnalités

### 🔍 Critères de Recherche

#### Informations Véhicule
- N° de Chassis
- Immatriculation
- Type de véhicule
- Marque
- Modèle
- Couleur
- État (Bon, Moyen, Mauvais, En panne)
- Provenance
- Service
- Date de fabrication (période)

#### Affectation & Conducteur
- Statut d'affectation (Affecté / Non affecté)
- Conducteur spécifique
- Date d'affectation (période)

#### Maintenance
- Statut de maintenance (En attente, En cours, Terminé)
- Type de panne
- Date de maintenance (période)

#### Options de Tri
- Trier par : Date création, N° Chassis, Immatriculation, Date fabrication, État
- Ordre : Croissant ou Décroissant

### 📊 Formats d'Export

1. **PDF**
   - Format paysage A4
   - Statistiques résumées
   - Tableau détaillé avec mise en forme

2. **Excel**
   - 14 colonnes de données
   - En-têtes en gras
   - Colonnes auto-dimensionnées
   - Compatible Excel/LibreOffice

3. **TXT**
   - Format texte brut
   - Facile à lire
   - Compatible tous systèmes

## 🚀 Utilisation

### Accès au Module

1. Se connecter à l'application
2. Dans le menu latéral, section "Parc automobile"
3. Cliquer sur "Recherche Avancée"

OU

Accéder directement via : `/parc-auto/recherche`

### Effectuer une Recherche

1. Remplir un ou plusieurs critères de recherche
2. Cliquer sur "Rechercher"
3. Les résultats s'affichent dans un tableau paginé

### Exporter les Résultats

Après avoir effectué une recherche :
1. Les boutons d'export apparaissent en haut des résultats
2. Choisir le format souhaité : PDF, Excel ou TXT
3. Le fichier se télécharge automatiquement

## 🔧 Fichiers Créés

### Contrôleur
- `app/Http/Controllers/Utilisateur/RechercheVehiculeController.php`

### Vues
- `resources/views/utilisateur/parc-auto/recherche.blade.php` - Page de recherche
- `resources/views/utilisateur/parc-auto/export-pdf.blade.php` - Template PDF

### Routes
Ajoutées dans `routes/web.php` :
- `GET /parc-auto/recherche` - Afficher la page de recherche
- `POST /parc-auto/recherche` - Effectuer la recherche
- `POST /parc-auto/export` - Exporter les résultats

## 💡 Exemples d'Utilisation

### Recherche Simple
Rechercher tous les véhicules de type "Camion" :
- Sélectionner le type "Camion"
- Cliquer sur "Rechercher"

### Recherche Avancée
Trouver tous les véhicules Toyota affectés en maintenance :
- Sélectionner la marque "Toyota"
- Sélectionner le statut de maintenance "En cours"
- Cliquer sur "Rechercher"

### Recherche par Période
Véhicules fabriqués entre 2020 et 2023 :
- Date Fabrication (Début) : 01/01/2020
- Date Fabrication (Fin) : 31/12/2023
- Cliquer sur "Rechercher"

## 🔒 Permissions

Les utilisateurs doivent avoir la permission `Gestion Parc Autos` pour accéder au module.

## 📦 Dépendances

- Laravel 10+
- Barryvdh/DomPDF (pour export PDF)
- PhpSpreadsheet (pour export Excel)
- Bootstrap 4/5 (pour l'interface)
- jQuery & DataTables (pour le tableau)

## 🎨 Interface

L'interface est divisée en sections :
1. **Filtres** - Organisés par catégories avec accordéons
2. **Boutons d'action** - Rechercher et Réinitialiser
3. **Résultats** - Tableau paginé avec statistiques
4. **Export** - Boutons colorés pour chaque format

## ⚙️ Configuration

Aucune configuration supplémentaire nécessaire. Le module utilise les modèles et relations existants.

## 🐛 Dépannage

### Problème d'export PDF
Vérifier que le package `barryvdh/laravel-dompdf` est installé :
```bash
composer require barryvdh/laravel-dompdf
```

### Problème d'export Excel
Vérifier que `phpoffice/phpspreadsheet` est installé :
```bash
composer require phpoffice/phpspreadsheet
```

## 📝 Notes

- Les recherches sont sauvegardées en session pour l'export
- Pagination par défaut : 20 résultats par page
- Les relations sont chargées en eager loading pour optimiser les performances
- Support des recherches insensibles à la casse (ILIKE)

## 🔄 Améliorations Futures

- [ ] Export CSV
- [ ] Sauvegarde de filtres personnalisés
- [ ] Graphiques de statistiques
- [ ] Comparaison de périodes
- [ ] Envoi par email

---
**Date de création** : 30 janvier 2026
**Dernière mise à jour** : 30 janvier 2026
