# Modélisation UML : Diagramme de Classes Statique — Itération 2 (Sprint 2)

- **Itération :** Itération 2 (Sprint 2)
- **Itération précédente (Sprint 1) :** Modélisation de l'entité statique `Article` (`id`, `title`, `slug`, `excerpt`, `content`, `author_name`, `reading_time`, `is_published`, `published_at`).
- **Incrément Sprint 2 :** Ajout de l'entité `Category` et de la relation `1` à `0..*` vers `Article`, en lien avec [l'ADR-01](../architecture/adr-01-consultation-article.md). *(Les échanges dynamiques des services `ArticleService` / `CategoryService` relèvent du diagramme de séquence.)*

## 1. Diagramme de Classes Statique (Itération 2)

```mermaid
classDiagram
    class Category {
        +int id
        +string name
        +string slug
        +string color
        +string description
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
    }

    Category "1" --> "0..*" Article : classe
```

## 2. Règles de Cardinalité & Intégrité (Itération 2)
- Une `Category` peut classer zéro ou plusieurs `Article` (`0..*`).
- Un `Article` appartient à une `Category` (`category_id`).
- La suppression d'une `Category` liée à au moins un `Article` est interdite (`restrictOnDelete`).
