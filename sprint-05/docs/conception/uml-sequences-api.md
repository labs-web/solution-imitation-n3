# Modélisation UML : Séquences API RESTful & SPA Alpine.js (Sprint 5)

Ce document modélise les interactions réseau du **Sprint 5** (*SPA Alpine.js* et *Laravel Sanctum*).

## 1. Séquence : Recherche et Filtrage SPA (`/api/v1/articles`)

```mermaid
sequenceDiagram
    participant U as Visiteur (Navigateur)
    participant C as articleSearch.js (Alpine)
    participant S as articleApiService.js
    participant API as ArticleApiController
    participant DB as MySQL 8.0

    U->>C: Saisit mot-clé ou clique catégorie/tag
    C->>S: fetchArticles(endpoint, { q, category, tag })
    S->>API: GET /api/v1/articles?q=...
    API->>DB: scopePublished() + scopeSearch()
    DB-->>API: Articles paginés
    API-->>S: JSON ArticleResource (200 OK)
    S-->>C: payload.data + payload.meta
    C-->>U: Met à jour la grille sans rechargement
```

## 2. Séquence : Authentification Token Sanctum (`/api/v1/my-articles`)

```mermaid
sequenceDiagram
    participant Client as Client API (Postman / Mobile)
    participant Auth as AuthTokenController
    participant Guard as Middleware auth:sanctum
    participant API as ArticleApiController

    Client->>Auth: POST /api/v1/auth/token (email, password)
    Auth-->>Client: 201 Created { token: "1|..." }
    Client->>Guard: GET /api/v1/my-articles (Authorization: Bearer 1|...)
    Guard->>API: Utilisateur authentifié injecté
    API-->>Client: 200 OK (ArticleResource collection)
```

## 3. Séquence : CRUD Catégories SPA (`/api/v1/admin/categories`)

```mermaid
sequenceDiagram
    participant Admin as Admin (Navigateur)
    participant C as categoryManager.js (Alpine)
    participant S as categoryApiService.js
    participant Guard as Sanctum statefulApi() + CSRF
    participant API as CategoryApiController
    participant Svc as CategoryService (MySQL)

    Admin->>C: Crée, modifie ou supprime une catégorie
    C->>S: createCategory / updateCategory / deleteCategory
    S->>Guard: POST/PUT/DELETE /api/v1/admin/categories (Cookie + X-CSRF-TOKEN)
    Guard->>API: Session authentifiée (auth:sanctum)
    API->>Svc: Appelle le service métier Eloquent
    Svc-->>API: Catégorie ou DomainException (articles liés -> 422)
    API-->>S: JSON CategoryResource (201/200) ou erreur (422)
    S-->>C: Met à jour la liste et le message flash sans rechargement
```
