# Architecture Initiale : Deux Couches Découplées & Modèle de Données

Ce document définit l'architecture logicielle de référence du **Blog des Lauréats** au démarrage du Sprint 1.

## 1. Architecture en Deux Couches (Contrôleur léger → Service métier → Données)

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Couche Contrôleur (Présentation)"]
    CTRL --> SVC["Couche Service Métier"]
    SVC --> DB[("Base de Données")]
    CTRL --> VIEW["Vue / Interface"]
```

### Responsabilités de Chaque Couche
- **Couche Contrôleur (Présentation) :** Reçoit la demande de l'utilisateur, appelle le Service métier et retourne la vue ou la réponse adaptée. Aucun accès direct aux données n'y est placé.
- **Couche Service Métier :** Encapsule les règles métier (filtrage des articles publiés, calcul du temps de lecture, gestion d'un article absent) et interroge les données.
- **Couche Données :** Stocke et structure les entités persistantes de l'application.

## 2. Schéma Relationnel Initial (`erDiagram`)

```mermaid
erDiagram
    ARTICLES {
        bigint id PK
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

- **Décision associée :** Voir [ADR-01 : Architecture en deux couches pour la consultation d'article](./adr-01-consultation-article.md).
