# Sécurité

## Mesures présentes

- mots de passe hachés avec `password_hash()` et vérifiés avec `password_verify()` ;
- requêtes SQL préparées via PDO ;
- mode d’erreur PDO explicite et émulation des requêtes désactivée ;
- identifiant de session régénéré après authentification ;
- cookies de session `HttpOnly`, `SameSite=Lax` et `Secure` sous HTTPS ;
- jetons CSRF pour inscription, connexion, publication et déconnexion ;
- échappement HTML centralisé avant affichage ;
- contrôle MIME, taille maximale et nom aléatoire pour les images ;
- configuration de base de données séparée du code grâce à `.env`.

## Secrets

Le dépôt ne doit contenir ni mot de passe réel, ni jeton d’accès, ni fichier `.env`. `.env.example` décrit uniquement les clés nécessaires avec des valeurs locales non sensibles.

Si un secret a déjà été publié, le supprimer d’un commit récent ne suffit pas : il faut le révoquer, le remplacer et, si nécessaire, nettoyer l’historique Git.

## Limites connues

Ce projet reste une application pédagogique. Avant une exposition publique, prévoir :

- HTTPS obligatoire et en-têtes HTTP de sécurité (CSP, HSTS, `X-Content-Type-Options`) ;
- limitation de fréquence sur la connexion et l’inscription ;
- validation métier plus complète et journalisation ;
- contrôle d’autorisation par propriétaire ou rôle ;
- stockage des images hors du dossier directement exécutable ;
- analyse antivirus des fichiers dans un contexte à risque ;
- politique de mot de passe et récupération de compte ;
- tests automatisés de sécurité.

## Identifiants de démonstration

Aucun compte partagé n’est versionné. La procédure recommandée consiste à créer un compte local après l’import de la base.

## Signaler une vulnérabilité

Ne pas publier de secret ni de preuve d’exploitation dans une issue publique. Contacter le propriétaire du dépôt via son profil GitHub avec une description minimale permettant de reproduire le problème.
