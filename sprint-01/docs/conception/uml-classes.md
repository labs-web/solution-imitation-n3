# Modélisation UML : Diagramme de Classes Statique — Itération 1 (Sprint 1)

- **Itération :** Itération 1 (Sprint 1)
- **Itération précédente :** Aucune (première modélisation statique issue de `US-01` et de [l'ADR-01](../architecture/adr-01-consultation-article.md)).
- **Périmètre :** Modèle de domaine **statique** uniquement (*la vue dynamique des échanges entre composants relève du diagramme de séquence*).

## 1. Diagramme de Classes Statique (Itération 1)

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

## 2. Règles Structurelles (Itération 1)
- Un `Article` possède un identifiant unique `id`, un `slug` unique pour l'URL et un indicateur `is_published` associé à `published_at`.
- `reading_time` stocke le temps de lecture estimé en minutes (`>= 1`).
- **Prochaine itération (Sprint 2) :** ajout de l'entité `Category` et de la relation avec `Article`.
