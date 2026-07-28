# Cuisinea

<p align="center">
  <img src="assets/images/logo-cuisinea-horizontal.jpg" alt="Logo Cuisinea" width="420">
</p>

<p align="center">
  Application web de partage de recettes développée en PHP avec MySQL, PDO et Bootstrap.
</p>

<p align="center">
  <a href="#fonctionnalités">Fonctionnalités</a> ·
  <a href="#architecture">Architecture</a> ·
  <a href="#installation-locale">Installation</a> ·
  <a href="docs/SECURITY.md">Sécurité</a>
</p>

## Présentation

Cuisinea est un projet pédagogique full stack permettant de consulter, publier et organiser des recettes de cuisine. L’application illustre un parcours web complet : affichage dynamique depuis une base MySQL, création de compte, authentification par session, formulaires, téléversement d’images et interface responsive.

> **English summary:** Cuisinea is a server-rendered recipe-sharing application built with PHP, MySQL/PDO and Bootstrap. It demonstrates authentication, relational data access, image uploads and responsive UI integration.

## Fonctionnalités

| Visiteur | Membre authentifié |
|---|---|
| Découvrir les dernières recettes | Accéder aux mêmes fonctionnalités publiques |
| Parcourir le catalogue complet | Publier une nouvelle recette |
| Consulter ingrédients et instructions | Ajouter une image à une recette |
| Créer un compte | Se déconnecter de manière sécurisée |
| Se connecter | Conserver une session utilisateur |

Les données de démonstration incluses contiennent trois catégories — **Entrée**, **Plat** et **Dessert** — ainsi que des exemples réels comme la mousse au chocolat, le gratin dauphinois et la salade de chèvre.

## Aperçu du parcours

```mermaid
flowchart LR
    A["Accueil"] --> B["Catalogue"]
    B --> C["Fiche recette"]
    A --> D["Inscription / connexion"]
    D --> E["Espace authentifié"]
    E --> F["Ajout d'une recette"]
    F --> B
```

Le dépôt ne contient pas encore de captures d’écran dédiées. Les visuels de recettes et le logo d’origine sont toutefois conservés dans `assets/images` et `uploads/recipes`. Une galerie de captures fait partie de la [feuille de route](#feuille-de-route).

## Stack technique

| Couche | Technologies |
|---|---|
| Back-end | PHP 8.1+, sessions PHP |
| Données | MySQL 5.7+/8.x, PDO, requêtes préparées |
| Front-end | HTML5, CSS3, Bootstrap 5 |
| Sécurité | `password_hash`, `password_verify`, jetons CSRF, échappement HTML |
| Ressources | Images locales, téléversement JPEG/PNG/WebP |

## Architecture

```text
cuisinea/
├── assets/                    # Styles, logo et image par défaut
├── docs/                      # Architecture, installation, sécurité et audit
├── lib/                       # Accès aux données et services PHP
├── templates/                 # En-tête, pied de page et carte recette
├── uploads/recipes/           # Images de démonstration
├── index.php                  # Page d’accueil
├── recettes.php               # Catalogue
├── recette.php                # Détail d’une recette
├── ajout_modification_recette.php
├── inscription.php / login.php / logout.php
└── studi_cuisinea.sql         # Schéma et données de démonstration
```

Le projet suit une structure PHP simple adaptée à son objectif pédagogique :

- les pages racines pilotent les cas d’usage ;
- `lib/` centralise la configuration, la connexion PDO et les requêtes ;
- `templates/` mutualise la présentation ;
- MySQL assure la persistance des utilisateurs, catégories et recettes.

Une explication plus détaillée est disponible dans [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Installation locale

### Prérequis

- PHP **8.1 ou supérieur** avec l’extension `pdo_mysql`
- MySQL **5.7+** ou MariaDB équivalent
- Un serveur local tel que PHP Built-in Server, XAMPP, WampServer ou MAMP

### Démarrage rapide

1. Cloner le dépôt :

   ```bash
   git clone https://github.com/EngGhada/cuisinea.git
   cd cuisinea
   ```

2. Créer la base et importer les données :

   ```sql
   CREATE DATABASE studi_cuisinea
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```

   ```bash
   mysql -u root -p studi_cuisinea < studi_cuisinea.sql
   ```

3. Copier la configuration d’exemple :

   ```bash
   cp .env.example .env
   ```

   Sous PowerShell : `Copy-Item .env.example .env`

4. Adapter les identifiants MySQL dans `.env`, puis lancer :

   ```bash
   php -S localhost:8000
   ```

5. Ouvrir `http://localhost:8000`.

Le guide complet, y compris XAMPP/WampServer et les permissions du dossier d’images, se trouve dans [docs/INSTALLATION.md](docs/INSTALLATION.md).

## Variables d’environnement

| Variable | Exemple local | Rôle |
|---|---|---|
| `DB_HOST` | `127.0.0.1` | Hôte MySQL |
| `DB_PORT` | `3306` | Port MySQL |
| `DB_NAME` | `studi_cuisinea` | Nom de la base |
| `DB_USER` | `root` | Utilisateur local |
| `DB_PASSWORD` | *(vide localement)* | Mot de passe MySQL |

Le fichier `.env` est ignoré par Git. Seul `.env.example`, sans secret, doit être versionné.

## Comptes de démonstration

Aucun identifiant n’est publié dans le dépôt. Après installation, créez un compte depuis la page **Inscription**. Cette approche évite d’exposer un mot de passe réutilisable.

## Sécurité

Le projet utilise notamment :

- des requêtes PDO préparées ;
- le hachage natif des mots de passe ;
- des cookies de session `HttpOnly` et `SameSite=Lax` ;
- la régénération de session après connexion ;
- des jetons CSRF sur les opérations d’écriture ;
- l’échappement des contenus affichés ;
- une liste blanche de formats et une limite de taille pour les images.

Les limites connues et recommandations avant toute mise en production sont documentées dans [docs/SECURITY.md](docs/SECURITY.md).

## Documentation

- [Architecture et flux de données](docs/ARCHITECTURE.md)
- [Installation détaillée](docs/INSTALLATION.md)
- [Sécurité et limites](docs/SECURITY.md)
- [Audit technique et décisions](docs/AUDIT.md)

## Feuille de route

- [ ] Ajouter une galerie de captures d’écran
- [ ] Ajouter la modification et la suppression des recettes
- [ ] Associer chaque recette à son auteur
- [ ] Mettre en place recherche, filtres et pagination
- [ ] Ajouter des tests automatisés
- [ ] Préparer un environnement Docker
- [ ] Déployer une démonstration publique avec des secrets gérés côté serveur

## Contexte

Projet réalisé dans le cadre d’un parcours de développement web afin de pratiquer PHP, MySQL, PDO, Bootstrap et les fondamentaux de la sécurité applicative.

---

**Statut :** projet de portfolio maintenu à des fins pédagogiques. Aucune licence open source n’est déclarée à ce jour.
