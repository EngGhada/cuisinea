# Architecture de Cuisinea

## Vue d’ensemble

Cuisinea est une application PHP rendue côté serveur. Chaque page orchestre un cas d’usage, appelle les fonctions de `lib/`, puis compose la réponse HTML à l’aide de `templates/`.

```mermaid
flowchart TB
    U["Navigateur"] --> P["Pages PHP"]
    P --> T["Templates HTML / Bootstrap"]
    P --> S["Services lib/"]
    S --> PDO["PDO — requêtes préparées"]
    PDO --> DB[("MySQL")]
    P --> FS["uploads/recipes"]
    S --> SESSION["Session PHP"]
```

## Responsabilités

### Pages racines

- `index.php` : sélection des dernières recettes et page d’accueil.
- `recettes.php` : catalogue complet.
- `recette.php` : détail d’une recette.
- `ajout_modification_recette.php` : publication protégée par authentification.
- `inscription.php`, `login.php`, `logout.php` : cycle de session.

### Bibliothèque `lib/`

- `config.php` : constantes fonctionnelles et menu.
- `environment.php` : chargement facultatif du fichier `.env`.
- `pdo.php` : connexion MySQL centralisée.
- `recipe.php`, `category.php`, `user.php` : accès aux données.
- `session.php` : démarrage sécurisé de session et protection CSRF.
- `tools.php` : utilitaires d’affichage et de transformation.

### Présentation

- `templates/header.php` : navigation, identité visuelle et état de connexion.
- `templates/recipe_partial.php` : carte réutilisable.
- `templates/footer.php` : pied de page commun.
- `assets/css/` : thème Bootstrap et styles propres au projet.

## Modèle de données

```mermaid
erDiagram
    CATEGORIES ||--o{ RECIPES : classe
    CATEGORIES {
        int id PK
        string name
    }
    RECIPES {
        int id PK
        int category_id FK
        string title
        text description
        text ingredients
        text instructions
        string image
    }
    USERS {
        int id PK
        string email
        string password
        string first_name
        string last_name
        string role
    }
```

La table `users` gère actuellement l’authentification, mais les recettes ne sont pas encore reliées à leur auteur. Cette relation est identifiée dans la feuille de route.

## Flux : publication d’une recette

1. Le membre se connecte ; le serveur régénère l’identifiant de session.
2. La page d’ajout vérifie la session et le jeton CSRF.
3. Le serveur valide les champs et, si présente, l’image.
4. L’image autorisée est stockée dans `uploads/recipes/`.
5. La recette est insérée au moyen d’une requête PDO préparée.
6. Le catalogue peut immédiatement afficher la nouvelle entrée.

## Choix et compromis

Cette architecture volontairement simple rend le projet lisible sans framework. Pour une évolution à plus grande échelle, les prochaines étapes naturelles seraient un routeur, une séparation contrôleurs/services, un gestionnaire de dépendances et une suite de tests.
