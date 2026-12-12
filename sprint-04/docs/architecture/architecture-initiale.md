# Architecture Initiale : Deux Couches Découplées & Modèle de Données

Ce document définit l'architecture logicielle de référence du **Blog des Lauréats** sous **Laravel 13** et **MySQL 8.0**.

## 1. Architecture en Deux Couches (Contrôleur Mince -> Service -> Eloquent)

```mermaid
flowchart LR
    HTTP["Requête HTTP"] --> ROUTE["routes/web.php"]
    ROUTE --> CTRL["Contrôleur Mince (Home, Article, Auth, Profile, Laureate, Dashboard\\Article, Admin\\Category, Admin\\Moderation)"]
    CTRL --> SVC["Service Métier (ArticleService, ArticleStateService, CategoryService, UserService, TagService)"]
    SVC --> MODEL["Modèle Eloquent (Article, Category, User, Tag)"]
    MODEL --> MYSQL[("MySQL 8.0")]
    CTRL --> VIEW["Vue Blade + Tailwind CSS + Preline UI"]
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
    ARTICLES ||--o{ ARTICLE_TAG : associe
    TAGS ||--o{ ARTICLE_TAG : qualifie
    USERS {
        bigint id PK
        string name
        string email UK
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
```

- **Décisions associées :**
  - [ADR-01 : Architecture en deux couches pour la consultation d'article](./adr-01-consultation-article.md)
  - [ADR-02 : Catégories, intégrité restrictOnDelete et routage /admin/categories](./adr-02-categories-filtrage.md)
  - [ADR-03 : Authentification native, tags Many-to-Many et ArticlePolicy](./adr-03-auth-tags-policy.md)
  - [ADR-04 : Machine à états ArticleStatus, middleware HTTP et compteur de vues](./adr-04-machine-a-etats-middlewares.md)
