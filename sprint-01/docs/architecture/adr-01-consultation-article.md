# ADR-01 : Organisation en 2 couches (Contrôleur léger -> Service métier)

- **Statut :** Accepté
- **Date :** 2026-12-09

## Contexte
Pendant le Sprint 1, l'application doit afficher la liste des articles sur la page d'accueil et ouvrir un article complet (`US-01`). Si l'on place les requêtes vers la base de données directement dans le Contrôleur, la logique métier se mélange à la couche de présentation.

## Décision
Nous organisons l'architecture en **2 couches simples** :
- Le **Contrôleur** reste léger : il reçoit la demande de l'utilisateur, appelle le Service métier et affiche la vue.
- Le **Service métier** s'occupe de rechercher les articles publiés dans la base de données et de gérer le cas où l'article n'existe pas.

Nous n'ajoutons pas de couches supplémentaires inutiles pour garder l'architecture simple à comprendre et à maintenir.

## Conséquences
- **Avantages :**
  - La couche de présentation reste légère et lisible.
  - La logique métier et l'accès aux données sont centralisés dans le Service métier.
  - Les tests sont plus simples à écrire.
- **Limites :**
  - Le Service métier est directement couplé à la base de données du projet, ce qui suffit pour le périmètre actuel.
