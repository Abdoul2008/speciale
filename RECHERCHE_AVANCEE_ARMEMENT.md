# 🔫 Recherche Avancée - Parc Armement

## 📋 Vue d'ensemble

La page de recherche avancée du parc armement offre une interface intuitive avec **cases à cocher** et **intervalles de dates** permettant toutes les combinaisons de recherche possibles pour gérer efficacement l'inventaire des armes.

## ✨ Fonctionnalités

### 1. **Recherche par État de l'Arme** (Checkboxes)

Filtrez les armes selon leur état :

- ✅ **Bon** - Armes en bon état
- ⚠️ **Moyen** - Armes en état moyen  
- ❌ **Mauvais** - Armes en mauvais état
- 🚫 **Hors Service** - Armes hors service

**Exemple :** Cocher "Bon" et "Moyen" affichera uniquement les armes opérationnelles.

### 2. **Sélection Multiple par Catégorie, Type, Marque et Calibre**

**Listes scrollables avec cases à cocher** pour une sélection flexible :

- 📦 **Catégories** - Pistolet, Fusil, Mitrailleuse, etc.
- 🔧 **Types d'armes** - Arme de poing, Arme longue, etc.
- 🏷️ **Marques** - Toutes marques disponibles
- 🎯 **Calibres** - Tous calibres disponibles

### 3. **Intervalles de Dates**

Trois types d'intervalles de dates :

#### 📅 Date de Création de l'Arme
Recherchez les armes créées entre deux dates.
- **De :** Date de début
- **À :** Date de fin
- **Exemple :** Armes créées entre 2020 et 2025

#### 📆 Date d'Affectation
Filtrez les armes affectées durant une période.
- **De :** Date de début d'affectation
- **À :** Date de fin d'affectation
- **Exemple :** Armes affectées en janvier 2026

#### 🗄️ Date d'Enregistrement Système
Trouvez les armes enregistrées dans le système entre deux dates.
- **De :** Date de début
- **À :** Date de fin
- **Exemple :** Armes ajoutées ce mois-ci

### 4. **Statut d'Affectation** (Checkboxes)

Recherchez selon le statut :

- 🔵 **Armes Affectées** - Actuellement assignées à un utilisateur
- ⚫ **Armes Non Affectées** - Disponibles sans affectation

### 5. **Sélection Multiple d'Utilisateurs et Services**

**Listes déroulantes multiples** (Ctrl+Click) :

- 👥 **Utilisateurs** - Filtrez par un ou plusieurs utilisateurs
- 🏢 **Services** - Recherchez dans plusieurs services

### 6. **Champs de Recherche Texte**

- 🔢 **N° Série** - Recherche par numéro de série
- 🎨 **Couleur** - Filtre par couleur
- 📍 **Provenance** - Origine de l'arme
- 📝 **Observation** - Recherche dans les observations

### 7. **Résumé des Critères Actifs**

Un bandeau récapitulatif affiche tous les filtres appliqués au-dessus des résultats.

## 🔍 Exemples d'Utilisation

### Exemple 1 : Armes opérationnelles récemment affectées
```
✅ État : "Bon"
📆 Date d'affectation : De 2026-01-01 À 2026-01-31
```

### Exemple 2 : Pistolets d'une marque spécifique
```
📦 Catégories : "Pistolet"
🏷️ Marques : "Glock"
```

### Exemple 3 : Armes non affectées par calibre
```
🎯 Calibres : "9mm", "7.62mm"
⚫ Statut : "Armes Non Affectées"
```

### Exemple 4 : Armes d'un service créées récemment
```
🏢 Services : "Service Sécurité"
📅 Date de création : De 2025-01-01 À 2026-01-31
```

### Exemple 5 : Combinaison complexe
```
✅ États : "Bon" et "Moyen"
📦 Catégories : "Fusil" et "Mitrailleuse"
🏷️ Marques : Plusieurs marques sélectionnées
👥 Utilisateurs : Plusieurs utilisateurs
📆 Date d'affectation : De 2025-06-01 À 2026-01-31
```

## 📤 Export des Résultats

Les résultats peuvent être exportés dans 3 formats :

1. **📄 PDF** - Format imprimable avec mise en page
2. **📊 Excel** - Pour analyse de données
3. **📝 TXT** - Format texte brut

Tous les exports respectent les filtres appliqués.

## 🎯 Boutons d'Action

- **🔍 Lancer la Recherche** - Applique tous les filtres
- **🔄 Réinitialiser** - Efface tous les critères

## 🔧 Tri des Résultats

Options de tri :
- Date d'enregistrement système
- N° Série
- Date de création
- État

Ordre : Croissant ↑ ou Décroissant ↓

## 📊 Résultats Affichés

Le tableau des résultats affiche :
- **#** - Numéro de ligne
- **N° Série** - Numéro de série de l'arme
- **Catégorie** - Catégorie de l'arme
- **Type** - Type d'arme
- **Marque** - Marque
- **Calibre** - Calibre
- **État** - État avec badge coloré
- **Affectation** - Statut d'affectation
- **Utilisateur** - Nom de l'utilisateur affecté
- **Actions** - Bouton pour voir les détails

### Pagination
Les résultats sont paginés (20 armes par page) avec navigation en bas de page.

## 🎨 Interface

### Design Moderne
- **Checkboxes stylisées** avec effet hover
- **Badges colorés** pour les états
- **Listes scrollables** avec hauteur maximale de 250px
- **Groupes de dates** visuellement distincts

### Expérience Utilisateur
- **Labels clairs** avec icônes Font Awesome
- **Organisation logique** des sections
- **Boutons d'action** bien visibles
- **Messages d'aide** pour les sélections multiples
- **Résumé visuel** des critères actifs

## 💡 Conseils d'Utilisation

1. **Commencez large puis affinez** - Utilisez d'abord des critères généraux
2. **Combinez intelligemment** - Les filtres multiples offrent une grande précision
3. **Utilisez les intervalles de dates** - Plus flexible que des dates fixes
4. **Vérifiez le résumé** - Contrôlez vos critères avant d'analyser
5. **Exportez régulièrement** - Sauvegardez vos recherches importantes

## 🔗 Intégration

La recherche avancée s'intègre parfaitement avec :
- **Gestion des armes** - Affichage détaillé via le bouton "Voir"
- **Affectations** - Filtre par utilisateur et dates
- **Services** - Recherche multi-services
- **Exports** - Génération de rapports

## 🔐 Permissions

L'accès nécessite les permissions appropriées pour :
- Visualiser le parc armement
- Consulter les affectations
- Voir les informations utilisateurs

## 🚀 Améliorations Futures

Fonctionnalités potentielles :
- Filtres par maintenance
- Recherche par accessoires associés
- Historique d'affectations
- Alertes sur états critiques

## 📞 Support

Pour des questions ou suggestions, contactez l'équipe technique.

---

**Date de création :** 30 janvier 2026  
**Version :** 1.0 - Recherche Avancée Parc Armement
