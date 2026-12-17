# Diagramme de Classes Statique — Itération 2

- **Phase :** Conception *(vue statique du domaine ; la vue dynamique des échanges relève du diagramme de séquence)*.
- **Itération du diagramme :** Itération 2 *(évolue au Sprint 2)*.
- **Itération précédente :** [uml-classes-iteration-1.md](./uml-classes-iteration-1.md) (entité `Article`).
- **Incrément :** Ajout de l'entité `Category` et de la relation `1` à `0..*` vers `Article`, en lien avec [l'ADR-01](../architecture/adr-01-consultation-article.md).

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

## Règles de Cardinalité & Intégrité (Itération 2)
- Une `Category` peut classer zéro ou plusieurs `Article` (`0..*`).
- Un `Article` appartient à une `Category` (`category_id`).
- La suppression d'une `Category` liée à au moins un `Article` est interdite (`restrictOnDelete`).
