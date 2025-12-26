# TP 3 - Formulaires Symfony

## Description

Ce projet consiste à transformer une page HTML statique en une page dynamique avec Symfony.

### Travail réalisé

- **Création d'une page produit avec Symfony** : Transformation complète du HTML en architecture MVC Symfony
- **Utilisation de Twig** : Templates Twig pour afficher dynamiquement les données du produit
- **Intégration de Bootstrap 5.3** : Design responsive identique à la maquette originale via CDN
- **Formulaire avec Form Types Symfony** : Création de `ProductType.php` utilisant `IntegerType` pour la quantité (1-10) et `ChoiceType` pour la couleur (3 options)
- **Contrôleur Symfony** : `ProductController.php` avec gestion des routes `/product` (affichage) et `/cart` (traitement)

### Fonctionnalités

- **Page produit** (`/product`) : Affiche les écouteurs sans fil premium avec image, description détaillée et formulaire
- **Formulaire Symfony** : 
  - Champ quantité : validation automatique (1-10)
  - Sélection couleur : 3 options (Noir Matte, Blanc Perle, Argent)
  - Bouton "Add to Cart" stylisé Bootstrap
- **Validation** : Automatique via le système Symfony (contrôles min/max, options prédéfinies)
- **Page confirmation** (`/cart`) : Affiche les données soumises avec message de confirmation
- **Design Bootstrap 5.3** : Interface identique visuellement au HTML fourni, responsive


# Realisée par:
KHAFIFI hajar
