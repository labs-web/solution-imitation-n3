# ADR-01 : Architecture en Deux Couches (Contrôleur Mince -> Service -> Eloquent)

- **Statut :** Accepté
- **Date :** 2026-12-09
- **Contexte :** Le Sprint 1 implémente la page d'accueil publique et la consultation d'un article connecté à MySQL (`US-01`). Sans séparation claire, la logique de requête et d'erreur 404 finit dans le contrôleur.

## Décision
Nous adoptons une **architecture pragmatique en 2 couches** sous **Laravel 13** :
- `HomeController` et `ArticleController` restent strictement minces et reçoivent `ArticleService` par injection de dépendances dans leur constructeur.
- `ArticleService` porte la logique métier (temps de lecture, rejet si absent ou non publié) et appelle directement `Article::query()->published()->...`.
- Nous n'ajoutons pas d'interfaces `Contracts/` ni de classes `Repositories/`, car les apprenants travaillent exclusivement sur MySQL 8.0 avec Eloquent sans besoin de changer de source de données.

## Conséquences
- **Avantages :**
  - Contrôleurs lisibles de moins de 25 lignes sans logique SQL.
  - Code simple, direct et adapté aux épreuves de Live Coding de 40 minutes.
  - Tests TDD réalistes exécutés sur MySQL de test (`RefreshDatabase`) validant le vrai SQL.
- **Compromis :**
  - Couplage assumé du Service avec l'ORM Eloquent et MySQL 8.0.
