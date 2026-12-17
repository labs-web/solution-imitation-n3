# Feuille d'Engagement : Sprint 5 — SPA Réactive Alpine.js & API RESTful Sanctum

## 1. Fiche d'Identification du Sprint 5
- **Sprint :** Sprint 5 — SPA Réactive Alpine.js & API RESTful Sanctum
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Exposer l'API REST `/api/v1/*` avec `ArticleResource` et Laravel Sanctum, fournir `/dashboard/tokens` et structurer la recherche SPA Alpine.js en modules réutilisables.
- **Équipe & Rôles :** Product Owner, Scrum Master, Équipe de Développement Laravel 13.
- **Capacité engagée :** 8 Story Points (`US-07` : 5 pts, `US-11` : 3 pts).

## 2. User Stories Sélectionnées (Sprint Backlog)
- **US-07 — Recherche et filtrage SPA Alpine.js via API REST (5 Story Points) :**
  - Endpoint `GET /api/v1/articles` (`?q=`, `?category=`, `?tag=`) via `ArticleResource`.
  - Architecture modulaire Alpine.js (`services/articleApiService.js` + `components/articleSearch.js` + `app.js`) et bouton *Réinitialiser*.
- **US-11 — Authentification API par jetons Sanctum (3 Story Points) :**
  - Endpoints `/api/v1/auth/token`, `/api/v1/my-articles` protégés par `auth:sanctum` et page web `/dashboard/tokens`.

## 3. Découpage en Tâches Techniques
- **T5.1 — UML Séquences API & ADR-02 (4h) :** Rédiger `uml-sequences-api.md` et `adr-02-architecture-hybride-ssr-api.md` *(architecture hybride SSR + API REST + frontend modulaire)*.
- **T5.2 — Installation Sanctum & Scopes Modèles (4h) :** `laravel/sanctum`, `install:api`, `HasApiTokens`, `Article::scopeSearch()`.
- **T5.3 — API Resources, `TokenService` & Contrôleurs API/Web (8h) :** `ArticleResource`, `AuthorSummaryResource`, `ArticleApiController`, `AuthTokenController`, `Dashboard\TokenController`.
- **T5.4 — Architecture JS Alpine.js & Vues Blade (6h) :** `articleApiService.js`, `articleSearch.js`, `app.js`, `home.blade.php`, `dashboard/tokens/index.blade.php`.
- **T5.5 — Suite TDD PHPUnit API & Tokens (6h) :** `TokenServiceTest`, `ArticleApiTest`, `SanctumTokenApiTest`, `DashboardTokensTest`.
- **T5.6 — Piste Discovery S6 Spatie RBAC (4h) :** `backlog-refinement-s6.md`, `maquettes-sprint-6.md` et `admin/rbac-utilisateurs.html`.
- **T5.7 — DoD, SUS Design Thinking, Review 5 & Rétro 5 (4h) :** `rapport-dod-sprint-5.md`, `docs/design-thinking/test-*.md`, `pv-review-5.md`, `retrospective-5.md`.

## 4. Definition of Done (DoD) du Sprint 5
- Aucun champ sensible (`email`, `password`, `remember_token`) exposé sur `/api/v1/articles`.
- Zéro JavaScript métier en ligne dans `home.blade.php` (modules `services/` + `components/`).
- `npm run build` et `php artisan test` passent à 100% (`200`, `201`, `204`, `401`, `404`, `422`).
