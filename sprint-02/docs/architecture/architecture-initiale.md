# Architecture Initiale : Deux Couches Découplées & Modèle de Données

Ce document définit l'architecture logicielle de référence du **Blog des Lauréats** sous **Laravel 13** et **MySQL 8.0**.

## 1. Architecture en Deux Couches (Contrôleur Mince -> Service -> Eloquent)

```mermaid
flowchart LR
    HTTP["Requête HTTP"] --> ROUTE["routes/web.php"]
    ROUTE --> CTRL["Contrôleur Mince (Home, Article, Admin\\Category)"]
    CTRL --> SVC["Service Métier (ArticleService, CategoryService)"]
    SVC --> MODEL["Modèle Eloquent (Article, Category)"]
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
        string title
        string slug UK
        text excerpt
        longtext content
        string author_name
        smallint reading_time
        boolean is_published
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }
```

- **Décisions associées :**
  - [ADR-01 : Architecture en deux couches pour la consultation d'article](./adr-01-consultation-article.md)
  - [ADR-02 : Catégories, intégrité restrictOnDelete et routage /admin/categories](./adr-02-categories-filtrage.md)
