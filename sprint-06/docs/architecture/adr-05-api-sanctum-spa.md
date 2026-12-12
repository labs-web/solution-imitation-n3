# ADR-05 : API REST `/api/v1/*`, Laravel Sanctum et Alpine.js Modulaire

- **Statut :** Accepté (2026-12-09 — Sprint 5)
- **Contexte :** Le Sprint 5 ajoute la recherche instantanée sans rechargement (`US-07`) et l'accès API par jetons Sanctum (`US-11`).
- **Problème :** Comment garder un JavaScript propre, éviter toute fuite de données utilisateur dans l'API publique et sécuriser les endpoints auteur ?

## Décision Retenue
1. **Architecture Modulaire Alpine.js (`resources/js/`) :**
   - `services/articleApiService.js` et `services/categoryApiService.js` isolent les appels `fetch()`, `URLSearchParams`, les jetons CSRF (`<meta name="csrf-token">`) et `credentials: 'same-origin'`.
   - `components/articleSearch.js` encapsule l'état réactif de `/` (`q`, `category`, `tag`, `articles`, `meta`, `loading`, `error`).
   - `components/categoryManager.js` encapsule l'état réactif CRUD de `/admin/categories` (création, modification, suppression et compteurs sans rechargement).
   - `app.js` enregistre les composants avec `Alpine.data(...)`. Aucune logique JS en ligne dans Blade.
2. **Rendu Hybride Progressif (`/` et `/admin/categories`) + Sanctum Stateful :**
   - `bootstrap/app.php` active `$middleware->statefulApi()` pour authentifier les appels SPA `/api/v1/admin/categories` via le cookie de session et CSRF, tout en gardant les jetons Bearer sur `/api/v1/*`.
   - `home.blade.php` et `admin/categories/index.blade.php` conservent leur HTML Blade initial (SSR), puis basculent sur les composants Alpine réactifs.
3. **API RESTful Versionnée & `JsonResource` :**
   - Routes regroupées sous `/api/v1/*` (`routes/api.php`).
   - `ArticleResource` et `AuthorSummaryResource` exposent uniquement `id`, `name`, `promotion` (jamais `email`, `password` ou `remember_token`).
4. **Laravel Sanctum (Personal Access Tokens) :**
   - `POST /api/v1/auth/token` délivre un Bearer Token (`201` ou `401`), `DELETE /api/v1/auth/token` le révoque (`204`), et `/dashboard/tokens` offre la gestion web.

## Conséquences
- **Positives :** Code JS réutilisable et lisible, zéro fuite d'email dans l'API publique, compatibilité totale avec les tests SSR existants.
