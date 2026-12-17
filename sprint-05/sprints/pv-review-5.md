# Procès-Verbal de Sprint Review 5 : SPA Alpine.js & API Sanctum

## 1. Fiche d'Identification de la Séance
- **Sprint évalué :** Sprint 5 — SPA Réactive Alpine.js & API RESTful Sanctum
- **Date & Modalité :** 2026-12-09 — Revue contradictoire sur Laravel 13 et maquette Sprint 6
- **Participants :** Product Owner, Scrum Master, Lead Tech et Utilisateurs cibles
- **Sprint Goal rappelé :** Exposer `/api/v1/*` avec `ArticleResource` et Laravel Sanctum, fournir `/dashboard/tokens` et structurer la recherche SPA Alpine.js.

## 2. Démonstration Contradictoire de l'Incrément
- **Parcours 1 — Recherche SPA Alpine.js (`/`):** Saisie de mot-clé et combinaison catégorie + tag sans rechargement de page, bouton *Réinitialiser* fonctionnel.
- **Parcours 2 — CRUD Catégories SPA (`/admin/categories` et `/api/v1/admin/categories`) :** Création, édition en ligne et suppression AJAX via Sanctum Stateful (`statefulApi()` + CSRF), avec blocage métier HTTP 422 si des articles sont liés.
- **Parcours 3 — API RESTful & Sanctum (`/api/v1/*` et `/dashboard/tokens`) :** Création et révocation de jeton Bearer, appel `201`/`200`/`401`/`404`/`422` et masquage des emails auteurs.
- **Tests utilisateurs Design Thinking & SUS :**
  - **Résultat Sprint 5 (SUS `90/100`) :** Voir [test-utilisateur-sprint-5.md](../docs/design-thinking/test-utilisateur-sprint-5.md) — validé.
  - **Prototype Sprint 6 :** Voir [test-prototype-sprint-6.md](../docs/design-thinking/test-prototype-sprint-6.md) — [maquettes-sprint-6.md](../docs/conception/maquettes-sprint-6.md) validé avec ajustements.

## 3. Audit de Conformité à la Definition of Done (DoD)
- **Rapport DoD :** Voir [rapport-dod-sprint-5.md](../docs/qualite/rapport-dod-sprint-5.md) — tous les critères validés.
- **Tests PHPUnit & Build :** `70 passed (258 assertions)` en `8.67s`, `npm run build` OK en `2.86s` (`68` modules).

## 4. Bilan d'Acceptation des User Stories
- **US-07 — Recherche et filtrage SPA Alpine.js via API REST (5 pts) :** **Acceptée**.
- **US-11 — Authentification API par jetons Sanctum (3 pts) :** **Acceptée**.
- **Vélocité acquise :** 8 Story Points (cumul : 37 Story Points).

## 5. Décision Collégiale : GO
- **Arbitrage :** **GO** — Le Product Owner autorise le lancement du **Sprint 6** (*Administration Sécurisée Spatie RBAC & TDD*).
