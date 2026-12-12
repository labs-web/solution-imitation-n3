# Architecture Initiale : Deux Couches Découplées & Modèle de Données

Ce document définit l'architecture logicielle de référence du **Blog des Lauréats** sous **Laravel 13** et **MySQL 8.0**.

## 1. Architecture en Deux Couches (Contrôleur Mince -> Service -> Eloquent)

```mermaid
flowchart LR
    HTTP["Requête HTTP / API"] --> ROUTE["routes/web.php & routes/api.php"]
    ROUTE --> CTRL["Contrôleur Mince (Web, Dashboard, Admin & Api\\V1)"]
    CTRL --> SVC["Service Métier (Article, ArticleState, Category, User, Tag, Token)"]
    SVC --> MODEL["Modèle Eloquent (Article, Category, User, Tag, PersonalAccessToken)"]
    MODEL --> MYSQL[("MySQL 8.0")]
    CTRL --> VIEW["Blade + Alpine Modulaire (services/ + components/) / JsonResource"]
```

### Responsabilités de Chaque Couche
- **Routage (`routes/web.php`) :** Associe les URL nommées aux contrôleurs minces.
- **Contrôleurs minces (`app/Http/Controllers/`) :** Reçoivent la requête, appellent le service injecté et retournent une vue Blade ou une réponse HTTP. Aucune requête Eloquent directe n'y est tolérée.
- **Services métier (`app/Services/`) :** Encapsulent les règles métier (temps de lecture, gestion d'article introuvable ou non publié) et interrogent directement les modèles Eloquent.
- **Modèles & Base (`app/Models/`, `database/`) :** Gèrent le schéma relationnel MySQL, les attributs typés et les scopes locaux (`published()`).

## 2. Schéma Relationnel (`erDiagram`)

```mermaid
erDiagram
    CATEGORIES ||--o{ ARTICLES : classe
    USERS ||--o{ ARTICLES : redige
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : detient
    ARTICLES ||--o{ ARTICLE_TAG : associe
    TAGS ||--o{ ARTICLE_TAG : qualifie
    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string promotion
        text bio
        string linkedin_url
        string github_url
    }
    CATEGORIES {
        bigint id PK
        string name UK
        string slug UK
        string color
        text description
        timestamp created_at
        timestamp updated_at
    }
    ARTICLES {
        bigint id PK
        bigint category_id FK
        bigint user_id FK
        string title
        string slug UK
        text excerpt
        longtext content
        string author_name
        smallint reading_time
        string status
        text rejection_reason
        int views_count
        boolean is_published
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }
    TAGS {
        bigint id PK
        string name UK
        string slug UK
    }
    ARTICLE_TAG {
        bigint article_id FK
        bigint tag_id FK
    }
    PERSONAL_ACCESS_TOKENS {
        bigint id PK
        bigint tokenable_id FK
        string name
        string token UK
        text abilities
    }
```

- **Décisions associées :**
  - [ADR-01 : Architecture en deux couches pour la consultation d'article](./adr-01-consultation-article.md)
  - [ADR-02 : Catégories, intégrité restrictOnDelete et routage /admin/categories](./adr-02-categories-filtrage.md)
  - [ADR-03 : Authentification native, tags Many-to-Many et ArticlePolicy](./adr-03-auth-tags-policy.md)
  - [ADR-04 : Machine à états ArticleStatus, middleware HTTP et compteur de vues](./adr-04-machine-a-etats-middlewares.md)
  - [ADR-05 : API REST /api/v1/*, Laravel Sanctum et Alpine.js modulaire](./adr-05-api-sanctum-spa.md)
  - [ADR-06 : Contrôle d'accès RBAC 100 % Laravel natif (Enum UserRole, Gates et Middleware)](./adr-06-rbac-natif-laravel.md)
