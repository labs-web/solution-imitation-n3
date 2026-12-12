# Fiche Test Design Thinking : Incrément Sprint 5 (SPA Alpine.js & API Sanctum)

## 1. Cadre du Test Utilisateur & Protocole SUS
- **Objet testé :** Recherche SPA Alpine.js sur `/`, CRUD Catégories SPA sur `/admin/categories`, `/api/v1/articles`, `/api/v1/auth/token`, `/api/v1/my-articles`, `/api/v1/admin/categories` et `/dashboard/tokens`.
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 5.
- **Référence :** [sprint-5.md](../sprints/sprint-5.md) et [personas.md](../docs/analyse/personas.md).
- **Participants :** Youssef (apprenant, recherche SPA) et Sara (lauréate, jetons Sanctum).

## 2. Scénarios & Évaluation Ergonomique (SUS Simplifié)
- **Scénario 1 — Recherche SPA sans rechargement :** Saisir `"Eloquent"`, combiner catégorie + tag, puis cliquer *Réinitialiser*.
- **Scénario 2 — Jetons Sanctum (`/dashboard/tokens`) :** Générer un jeton, appeler `/api/v1/my-articles`, puis révoquer le jeton.
- **Satisfaction globale (SUS simplifié) :** `90 / 100` — Navigation fluide, zéro rechargement de page, copie immédiate du jeton claire.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Le filtrage combiné mot-clé + catégorie + tag met la grille à jour instantanément.
  - L'affichage unique du jeton Bearer est explicite et sécurisant.
- **Points de friction (`-`) :**
  - N'importe quel compte connecté accède encore à `/admin/categories` et `/admin/moderation` (si promotion remplie).
- **Questions posées (`?`) :**
  - Quand les rôles `admin` et `moderator` verrouilleront-ils l'accès d'administration ?
- **Idées & Décisions (`!`) :**
  - Déployer Spatie RBAC au Sprint 6 (`US-08`) pour bloquer en HTTP `403` les accès non autorisés.

## 4. Verdict du Test
- **Statut :** **Validé par les utilisateurs** (`US-07`, `US-11` acceptées).
