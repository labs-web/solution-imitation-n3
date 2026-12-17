# Affinement du Backlog : Préparation du Sprint 5

Ce document prépare les User Stories du **Sprint 5** à partir du [Product Backlog](./product-backlog-iteration-6.md).

## 1. Objectif du Sprint 5 Visé
Exposer une **API RESTful JSON (`/api/v1/*`)** sécurisée par **Laravel Sanctum** et `ArticleResource`, et brancher une recherche et un filtrage **SPA Alpine.js** sans rechargement sur la page d'accueil.

## 2. User Stories Raffinées (Critères INVEST & DoR)

### US-07 — Recherche et filtrage SPA Alpine.js via API REST (5 Story Points)
- **Énoncé :** En tant que Youssef, je souhaite rechercher et filtrer sans recharger la page afin de trouver un article très rapidement.
- **Critères d'acceptation :**
  - Endpoint public `GET /api/v1/articles` acceptant `?q=`, `?category=`, `?tag=`, retournant des `ArticleResource` paginées (zéro champ sensible exposé).
  - Barre de recherche Alpine.js sur `/` interrogeant `/api/v1/articles` via `fetch()` avec anti-rebond (`debounce`) et affichage dynamique.
- **Prérequis :** `routes/api.php` activé (`install:api` ou configuration `bootstrap/app.php`) et `App\Http\Resources\ArticleResource`.

### US-11 — Authentification API par jetons Sanctum (3 Story Points)
- **Énoncé :** En tant que Sara, je souhaite créer et révoquer mes jetons d'API Sanctum afin de consulter ou publier mes brouillons depuis un client externe.
- **Critères d'acceptation :**
  - Endpoints `/api/v1/auth/token`, `/api/v1/my-articles` protégés par `auth:sanctum` (HTTP `401` si absent).
  - Interface `/dashboard/tokens` pour créer et révoquer ses Personal Access Tokens.
- **Prérequis :** Paquet `laravel/sanctum` et trait `HasApiTokens` sur `User`.

## 3. Checklist Definition of Ready (DoR)
- `8` Story Points prêts pour le Sprint Planning 5.
- Maquettes S5 spécifiées dans [maquettes-sprint-5.md](../docs/conception/maquettes-sprint-5.md).
- Attention : vérifier la présence ou l'installation du skill/paquet Sanctum avant de démarrer le Sprint 5.
