# ADR-01 : Organisation en 2 parties (Contrôleur léger -> Service)

- **Statut :** Accepté
- **Date :** 2026-12-09

## Contexte
Pendant le Sprint 1, le site doit afficher la liste des articles sur la page d'accueil et ouvrir un article complet (`US-01`). Si l'on met les requêtes vers la base de données directement dans le contrôleur, le fichier devient vite long et difficile à lire.

## Décision
Nous organisons le code en **2 parties simples** :
- Le **Contrôleur** reste léger : il reçoit la demande du navigateur et appelle le Service, puis affiche la page.
- Le **Service** (`ArticleService`) s'occupe de chercher les articles publiés dans la base de données et de gérer le cas où l'article n'existe pas.

Nous n'ajoutons pas de couches supplémentaires inutiles pour garder le projet simple à comprendre et à maintenir.

## Conséquences
- **Avantages :**
  - Les contrôleurs restent courts et faciles à lire.
  - La logique de recherche des articles est rangée au même endroit dans le Service.
  - Les tests sont plus simples à écrire.
- **Limites :**
  - Le Service est lié directement à la base de données MySQL du projet, ce qui suffit largement pour nos besoins.
