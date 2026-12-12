# Rétrospective de Sprint 5 : SPA Alpine.js & API Sanctum

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 5 — SPA Réactive Alpine.js & API RESTful Sanctum
- **Date :** 2026-12-09
- **Participants :** Scrum Master, Lead Tech et Équipe de Développement
- **Cadre :** Inspection constructive orientée amélioration continue.

## 2. Bilan Réflexif (Les 4 Piliers)
- **Ce qui a bien fonctionné :**
  - L'architecture Alpine.js modulaire (`articleApiService.js` + `articleSearch.js` + `app.js`) garde `home.blade.php` lisible et sans code JavaScript en ligne.
  - Le rendu progressif SSR + SPA a gardé tous les anciens tests PHPUnit verts sans régression.
  - `ArticleResource` et `AuthorSummaryResource` garantissent zéro fuite d'email sur l'API publique.
- **Ce qui a ralenti ou posé problème :**
  - `laravel/sanctum` n'était pas préinstallé ; il a fallu lancer `php artisan install:api --no-interaction`.
- **Ce qu'on a appris :**
  - Toujours vérifier les paquets Composer avant le Sprint Planning et structurer Alpine.js via `Alpine.data()`.
- **Opportunités d'amélioration :**
  - Finaliser la matrice complète des permissions Spatie RBAC et les tests `403` vs `200` au Sprint 6.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 6)
- **Action 1 — TDD Strict Spatie RBAC (`403` / `200`) :**
  - **Responsable :** Équipe de Développement.
  - **Critère de mesure :** Chaque route `/admin/*` possède ses tests `403` (rôle insuffisant) et `200` (rôle autorisé).
- **Action 2 — Garde-fou Admin :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** Empêcher l'administrateur connecté de retirer son propre rôle `admin`.

## 4. Règles d'Équipe Actées
- Toute vue Alpine.js complexe place ses appels `fetch()` dans `resources/js/services/` et son état dans `resources/js/components/`.
