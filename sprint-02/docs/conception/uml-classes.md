# Modélisation — Phase Conception : Diagramme de Classes Statique

Ce document regroupe les itérations successives du **diagramme de classes statique** en phase **Conception** *(la vue dynamique des échanges entre composants relève du diagramme de séquence)*. Les itérations précédentes sont conservées.

## 1. Itération 1 (Sprint 1) *(conservée)*

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```

## 2. Itération 2 (Sprint 2)
- **Incrément par rapport à l'Itération 1 :** Ajout de l'entité `Category` et de la relation `1` à `0..*` vers `Article`, en lien avec [l'ADR-01](../architecture/adr-01-consultation-article.md).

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

### Règles de Cardinalité & Intégrité (Itération 2)
- Une `Category` peut classer zéro ou plusieurs `Article` (`0..*`).
- Un `Article` appartient à une `Category` (`category_id`).
- La suppression d'une `Category` liée à au moins un `Article` est interdite (`restrictOnDelete`).
