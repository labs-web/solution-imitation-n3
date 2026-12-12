# Modélisation UML : Diagramme de Classes (Sprint 2)

Ce document modélise les classes métier du Sprint 2 (*Catégories* et *Articles*) en lien avec [architecture-initiale.md](../architecture/architecture-initiale.md).

## 1. Diagramme de Classes Domaine & Services

```mermaid
classDiagram
    class Category {
        +int id
        +string name
        +string slug
        +string color
        +string description
        +articles() HasMany
    }

    class Article {
        +int id
        +int category_id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
        +category() BelongsTo
        +scopePublished(query) Builder
    }

    class CategoryService {
        +listCategoriesWithArticleCount() Collection
        +createCategory(array data) Category
        +updateCategory(Category category, array data) Category
        +deleteCategory(Category category) void
    }

    class ArticleService {
        +getFeaturedArticles(int limit) Collection
        +listPublishedArticles(int perPage, string categorySlug) LengthAwarePaginator
        +getPublishedArticleOrFail(int id) Article
        +calculateReadingTime(string content) int
    }

    Category "1" --> "0..*" Article : classe
    CategoryService ..> Category : gère
    ArticleService ..> Article : consulte
```

## 2. Règles de Cardinalité & Intégrité
- Une `Category` peut classer zéro ou plusieurs `Article` (`0..*`).
- Un `Article` appartient à une `Category` (`belongsTo`) via la clé étrangère `category_id`.
- La suppression d'une `Category` liée à au moins un `Article` est interdite (`restrictOnDelete` en MySQL et `\DomainException` dans `CategoryService`).
