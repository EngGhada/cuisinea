# Installation locale

## 1. Prérequis

- PHP 8.1+ avec `pdo_mysql`, `fileinfo` et `mbstring`
- MySQL 5.7+ ou MariaDB
- Git

Vérification rapide :

```bash
php --version
php -m
mysql --version
```

## 2. Récupérer le projet

```bash
git clone https://github.com/EngGhada/cuisinea.git
cd cuisinea
```

## 3. Préparer MySQL

```sql
CREATE DATABASE studi_cuisinea
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Puis importer le fichier fourni :

```bash
mysql -u root -p studi_cuisinea < studi_cuisinea.sql
```

Avec phpMyAdmin : créer `studi_cuisinea`, ouvrir l’onglet **Importer**, puis choisir `studi_cuisinea.sql`.

## 4. Configurer l’application

Créer une configuration locale :

```bash
cp .env.example .env
```

PowerShell :

```powershell
Copy-Item .env.example .env
```

Adapter les valeurs :

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=studi_cuisinea
DB_USER=root
DB_PASSWORD=
```

`.env` est exclu du dépôt. Ne jamais y copier un identifiant de production destiné à être partagé.

## 5. Lancer le projet

### Serveur PHP intégré

```bash
php -S localhost:8000
```

Ouvrir `http://localhost:8000`.

### XAMPP ou WampServer

1. Placer le projet dans `htdocs` (XAMPP) ou `www` (WampServer).
2. Démarrer Apache et MySQL.
3. Ouvrir l’URL locale correspondant au dossier.

## 6. Vérifier les droits d’écriture

Le serveur web doit pouvoir écrire dans :

```text
uploads/recipes/
```

Sous Windows avec XAMPP/WampServer, la configuration par défaut suffit généralement. Sous Linux/macOS, attribuer ce dossier à l’utilisateur du serveur web avec les droits minimaux nécessaires.

## 7. Parcours de vérification

1. Ouvrir l’accueil et le catalogue.
2. Consulter une recette de démonstration.
3. Créer un nouveau compte.
4. Se connecter.
5. Publier une recette avec une image JPEG, PNG ou WebP inférieure à 5 Mo.
6. Se déconnecter.

## Dépannage

| Symptôme | Vérification |
|---|---|
| Erreur de connexion MySQL | Valeurs de `.env`, service MySQL actif et extension `pdo_mysql` |
| Images non enregistrées | Droits sur `uploads/recipes/` et limite PHP `upload_max_filesize` |
| Accents incorrects | Base et connexion en `utf8mb4` |
| « Headers already sent » | Aucun affichage ne doit précéder une redirection PHP |
