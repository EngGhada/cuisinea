# Audit technique

## Périmètre

Audit du dépôt public `EngGhada/cuisinea` réalisé à partir du code source, du schéma SQL et des ressources présentes. Aucune documentation fonctionnelle ni capture d’écran externe n’a été utilisée.

## Points forts constatés

- application full stack cohérente et directement lisible ;
- modèle relationnel séparant recettes et catégories ;
- accès MySQL avec PDO et requêtes préparées ;
- mots de passe hachés avec les API natives de PHP ;
- composants visuels réutilisés via des templates ;
- interface Bootstrap responsive ;
- gestion d’images et image de remplacement ;
- jeu de données démontrant le parcours principal.

## Améliorations appliquées

| Domaine | Modification | Motif |
|---|---|---|
| Présentation | README complet, diagrammes et documentation | Rendre la valeur du projet compréhensible en quelques minutes |
| Configuration | Variables d’environnement et `.env.example` | Éviter les identifiants codés en dur |
| Base de données | Options PDO explicites | Échecs plus lisibles et requêtes natives |
| Sessions | Cookies renforcés et régénération | Réduire les risques de détournement de session |
| Formulaires | Validation et jetons CSRF | Protéger les opérations d’écriture |
| Affichage | Échappement HTML | Limiter les injections de contenu |
| Images | Limite 5 Mo et formats autorisés | Réduire le risque lié aux téléversements |
| Interface | Navigation, titres et pied de page nettoyés | Remplacer les éléments de démonstration génériques |

## Éléments conservés volontairement

- architecture PHP sans framework ;
- modèle de données existant ;
- pages et parcours fonctionnels d’origine ;
- identité visuelle orange et images existantes ;
- données SQL fournies.

Ces choix préservent le caractère authentique du projet tout en améliorant sa lisibilité et sa sécurité.

## Points restant dans la feuille de route

- relation entre utilisateur et recette ;
- modification/suppression avec autorisation ;
- recherche, filtres et pagination ;
- tests unitaires et fonctionnels ;
- captures d’écran et démonstration déployée ;
- migration vers une architecture avec contrôleurs et tests automatisés.
