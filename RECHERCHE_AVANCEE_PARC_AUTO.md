# 🚗 Recherche Avancée - Parc Automobile

## 📋 Vue d'ensemble

La page de recherche avancée du parc automobile a été entièrement repensée pour offrir une expérience utilisateur optimale avec des **cases à cocher** et des **intervalles de dates** permettant toutes les combinaisons de recherche possibles.

## ✨ Nouvelles Fonctionnalités

### 1. **Recherche par État du Véhicule** (Checkboxes)

Cochez une ou plusieurs options pour filtrer les véhicules selon leur état :

- ✅ **Bon** - Véhicules en bon état
- ⚠️ **Moyen** - Véhicules en état moyen
- ❌ **Mauvais** - Véhicules en mauvais état
- 🔧 **En panne** - Véhicules actuellement en panne

**Exemple :** Cocher "Bon" et "Moyen" affichera uniquement les véhicules en bon ou moyen état.

### 2. **Sélection Multiple par Types, Marques et Modèles**

Au lieu d'un simple menu déroulant, vous disposez maintenant de **listes avec cases à cocher scrollables** :

- 📋 **Types de véhicules** - Sélectionnez plusieurs types simultanément
- 🏷️ **Marques** - Filtrez par une ou plusieurs marques
- ⚙️ **Modèles** - Choisissez plusieurs modèles à la fois

**Avantage :** Liste scrollable si nombreux éléments, permettant de tout visualiser facilement.

### 3. **Intervalles de Dates**

Quatre types d'intervalles de dates sont disponibles :

#### 📅 Date de Fabrication
Recherchez les véhicules fabriqués entre deux dates spécifiques.
- **De :** Date de début
- **À :** Date de fin
- **Exemple :** Trouver tous les véhicules fabriqués entre 2020 et 2023

#### 📆 Date d'Affectation
Filtrez les véhicules affectés durant une période donnée.
- **De :** Date de début d'affectation
- **À :** Date de fin d'affectation
- **Exemple :** Véhicules affectés entre janvier et juin 2025

#### 🔧 Date de Maintenance
Identifiez les véhicules maintenus pendant une période spécifique.
- **De :** Date de début de maintenance
- **À :** Date de fin de maintenance
- **Exemple :** Maintenances effectuées en janvier 2026

#### 📦 Date de Création
Trouvez les véhicules enregistrés dans le système entre deux dates.
- **De :** Date de début
- **À :** Date de fin
- **Exemple :** Véhicules ajoutés au système ce mois-ci

### 4. **Statut d'Affectation** (Checkboxes)

Recherchez selon le statut d'affectation :

- 🔵 **Véhicules Affectés** - Actuellement assignés à un conducteur
- ⚫ **Véhicules Non Affectés** - Disponibles sans affectation

**Astuce :** Cochez les deux options pour voir tous les véhicules (affectés et non affectés).

### 5. **Sélection Multiple de Conducteurs et Services**

Utilisez les **listes déroulantes multiples** (maintenir Ctrl pour sélectionner plusieurs) :

- 👥 **Conducteurs** - Filtrez par un ou plusieurs conducteurs
- 🏢 **Services** - Recherchez dans plusieurs services à la fois

### 6. **Statut de Maintenance** (Checkboxes)

Combinez plusieurs statuts de maintenance :

- ⏳ **En attente** - Maintenance programmée mais non commencée
- 🔄 **En cours** - Maintenance actuellement en cours
- ✅ **Terminé** - Maintenance complétée
- ⚪ **Aucune maintenance** - Véhicules sans historique de maintenance

### 7. **Résumé des Critères Actifs**

Une fois la recherche lancée, un **bandeau récapitulatif** s'affiche au-dessus des résultats, montrant tous les critères de recherche appliqués. Cela permet de :

- ✔️ Vérifier visuellement les filtres actifs
- 🎯 Comprendre rapidement pourquoi certains résultats apparaissent
- 📊 Mieux documenter vos recherches

## 🎨 Interface Améliorée

### Design Moderne
- **Checkboxes stylisées** avec effet hover
- **Badges colorés** pour les états
- **Listes scrollables** pour une meilleure navigation
- **Groupes de dates** visuellement distincts

### Expérience Utilisateur
- **Labels clairs** avec icônes
- **Organisation logique** des sections
- **Boutons d'action** mis en évidence
- **Messages d'aide** pour les sélections multiples

## 🔍 Exemples d'Utilisation

### Exemple 1 : Véhicules en bon état récemment affectés
```
✅ État : Cocher "Bon"
📆 Date d'affectation : De 2026-01-01 À 2026-01-31
```

### Exemple 2 : Véhicules d'une marque spécifique en maintenance
```
🏷️ Marques : Cocher "Toyota"
🔧 Statut de maintenance : Cocher "En cours"
```

### Exemple 3 : Tous les véhicules fabriqués il y a plus de 5 ans
```
📅 Date de fabrication : À 2021-01-01
```

### Exemple 4 : Véhicules non affectés de plusieurs types
```
📋 Types : Cocher "Voiture", "Camion", "4x4"
⚫ Statut : Cocher "Véhicules Non Affectés"
```

### Exemple 5 : Combinaison complexe
```
✅ États : Cocher "Bon" et "Moyen"
🏷️ Marques : Cocher "Toyota" et "Nissan"
👥 Conducteurs : Sélectionner plusieurs conducteurs
📆 Date d'affectation : De 2025-06-01 À 2026-01-31
🔧 Statut de maintenance : Cocher "Terminé"
```

## 📤 Export des Résultats

Les résultats peuvent être exportés dans 3 formats :

1. **📄 PDF** - Format pour impression et archivage
2. **📊 Excel** - Pour analyse et traitement de données
3. **📝 TXT** - Format texte brut

Tous les exports respectent les filtres de recherche appliqués.

## 🎯 Boutons d'Action

- **🔍 Lancer la Recherche** - Applique tous les filtres sélectionnés
- **🔄 Réinitialiser** - Efface tous les critères et recharge la page

## 🔧 Tri des Résultats

Options de tri disponibles :
- Date de création
- N° Chassis
- Immatriculation
- Date de fabrication
- État

Ordre : Croissant ↑ ou Décroissant ↓

## 💡 Conseils d'Utilisation

1. **Commencez large** - Utilisez d'abord des critères généraux, puis affinez
2. **Combinez intelligemment** - Les filtres multiples offrent des recherches très précises
3. **Utilisez les intervalles de dates** - Plus flexible que des dates fixes
4. **Vérifiez le résumé** - Assurez-vous que vos critères sont corrects avant d'analyser les résultats
5. **Exportez régulièrement** - Sauvegardez vos recherches importantes

## 🔐 Permissions

L'accès à cette fonctionnalité nécessite les permissions appropriées pour :
- Visualiser le parc automobile
- Consulter les affectations
- Voir les informations de maintenance

## 📞 Support

En cas de problème ou pour des suggestions d'amélioration, contactez l'équipe technique.

---

**Date de mise à jour :** 30 janvier 2026  
**Version :** 2.0 - Recherche Avancée avec Checkboxes et Intervalles
