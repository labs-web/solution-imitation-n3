# Modélisation UML : Diagramme de Classes (Sprint 4)

Ce document modélise les entités, Enums et services jusqu'au **Sprint 4** en lien avec [architecture-initiale.md](../architecture/architecture-initiale.md).

## 1. Diagramme de Classes Domaine, États & Services

```mermaid
classDiagram
    class ArticleStatus {
        <<enumeration>>
        Draft
        Review
        Published
        Archived
        +label() string
        +badgeClasses() string
        +allowedTransitions() array
    }

    class Article {
        +int id
        +int category_id
        +int user_id
        +string title
        +string slug
        +int reading_time
        +ArticleStatus status
        +text rejection_reason
        +int views_count
        +boolean is_published
        +category() BelongsTo
        +user() BelongsTo
        +tags() BelongsToMany
    }

    class ArticleStateService {
        +submitForReview(Article article) Article
        +publish(Article article) Article
        +reject(Article article, string reason) Article
        +archive(Article article) Article
        +reopenAsDraft(Article article) Article
    }

    class User {
        +int id
        +string name
        +string email
        +string promotion
        +articles() HasMany
    }

    class Category {
        +int id
        +string name
        +articles() HasMany
    }

    class Tag {
        +int id
        +string name
        +articles() BelongsToMany
    }

    Article --> ArticleStatus : utilise
    ArticleStateService ..> Article : transitionne
    User "1" --> "0..*" Article : rédige
    Category "1" --> "0..*" Article : classe
    Article "0..*" --> "0..*" Tag : tagué
```

## 2. Règles Clés
- `ArticleStateService` centralise toutes les transitions d'états et garantit la cohérence entre `status`, `is_published`, `published_at` et `rejection_reason`.
- `ArticlePolicy` protège l'édition, la soumission, l'archivage et la suppression par l'auteur propriétaire.
