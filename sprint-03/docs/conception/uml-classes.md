# Modélisation UML : Diagramme de Classes (Sprint 3)

Ce document modélise les entités et services jusqu'au **Sprint 3** (*Utilisateurs*, *Catégories*, *Articles*, *Tags*) en lien avec [architecture-initiale.md](../architecture/architecture-initiale.md).

## 1. Diagramme de Classes Domaine & Sécurité

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string promotion
        +text bio
        +string linkedin_url
        +string github_url
        +articles() HasMany
    }

    class Category {
        +int id
        +string name
        +string slug
        +string color
        +articles() HasMany
    }

    class Article {
        +int id
        +int category_id
        +int user_id
        +string title
        +string slug
        +text excerpt
        +longText content
        +int reading_time
        +boolean is_published
        +category() BelongsTo
        +user() BelongsTo
        +tags() BelongsToMany
    }

    class Tag {
        +int id
        +string name
        +string slug
        +articles() BelongsToMany
    }

    class UserService {
        +registerLaureate(array data) User
        +updateProfile(User user, array data) User
        +listLaureatesWithArticleCount() Collection
        +getLaureateWithPublishedArticlesOrFail(int id) User
    }

    class ArticlePolicy {
        +update(User user, Article article) bool
        +delete(User user, Article article) bool
    }

    User "1" --> "0..*" Article : rédige
    Category "1" --> "0..*" Article : classe
    Article "0..*" --> "0..*" Tag : tagué
    UserService ..> User : gère
    ArticlePolicy ..> Article : autorise
```

## 2. Règles de Cardinalité & Sécurité
- Un `User` (lauréat) peut rédiger zéro ou plusieurs `Article` (`1..N`).
- Un `Article` peut porter plusieurs `Tag` et un `Tag` peut qualifier plusieurs `Article` (`N..N` via `article_tag` et `sync()`).
- `ArticlePolicy` autorise la modification ou la suppression uniquement si `$article->user_id === $user->id`.
